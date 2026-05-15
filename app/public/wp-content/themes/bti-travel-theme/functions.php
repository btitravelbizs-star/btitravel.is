<?php
/**
 * BTI Travel Theme Functions
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================================
// Bokun Integration
// ============================================================
require_once get_template_directory() . '/inc/class-bokun-api.php';
require_once get_template_directory() . '/inc/bokun-settings.php';
require_once get_template_directory() . '/inc/gallery-settings.php';
require_once get_template_directory() . '/inc/acf-fields.php';
require_once get_template_directory() . '/inc/clear-cache.php';

/**
 * Returns the URL for viewing a single Bokun activity on the site's product view page.
 * Falls back to the direct Bokun widget URL when no product-view page exists.
 *
 * @param int    $activity_id  Bokun activity ID.
 * @param string $channel_uuid Bokun channel UUID.
 * @return string
 */
function bti_tour_product_url( int $activity_id, string $channel_uuid = '' ): string {
    static $product_page_url = null;

    // Find a page using the Tour Product View template (result cached per request)
    if ( $product_page_url === null ) {
        $pages = get_pages( [
            'meta_key'   => '_wp_page_template',
            'meta_value' => 'page-tour-product.php',
            'number'     => 1,
            'post_status' => 'publish',
        ] );
        $product_page_url = ! empty( $pages )
            ? trailingslashit( get_permalink( $pages[0]->ID ) )
            : '';
    }

    if ( $product_page_url ) {
        return add_query_arg( 'activity', $activity_id, $product_page_url );
    }

    // Fallback: direct Bokun widget URL
    $ch = $channel_uuid ?: (string) get_option( 'bti_bokun_channel_uuid', '' );
    if ( $ch ) {
        return 'https://widgets.bokun.io/online-sales/' . $ch . '/experience/' . $activity_id;
    }

    return '';
}

/**
 * Global helper — returns normalised Bokun tour cards ready for the front-end.
 * Falls back to an empty array when the API is not configured or unreachable.
 *
 * @param int    $limit     Number of tours to return.
 * @param string $currency  ISO currency code.
 * @param string $lang      Language code.
 * @param string $operator  Optional operator/vendor name to filter by (case-insensitive).
 * @return array[]
 */
function bti_get_bokun_tours( int $limit = 3, string $currency = 'ISK', string $lang = 'EN', string $operator = '' ): array {
    $api = new BTI_Bokun_API();
    if ( ! $api->is_configured() ) {
        return [];
    }

    // When filtering by operator, paginate through ALL Bokun pages so no products are missed.
    // When no filter, fetch a single page up to the limit.
    if ( $operator !== '' ) {
        $raw = $api->get_all_activities( $currency, $lang );
    } else {
        $response = $api->get_activities( 1, max( $limit, 20 ), $currency, $lang );
        $raw      = BTI_Bokun_API::extract_items( $response );
    }

    // Filter by operator/vendor name when requested.
    if ( $operator !== '' ) {
        $operator_lc = strtolower( $operator );

        $raw = array_filter( $raw, function ( array $item ) use ( $operator_lc ): bool {
            // Bokun returns vendor info under different keys depending on the endpoint.
            $vendor = $item['vendor'] ?? $item['company'] ?? $item['operator'] ?? [];
            $candidates = [
                $vendor['title']       ?? '',
                $vendor['name']        ?? '',
                $vendor['companyName'] ?? '',
                $item['operatorTitle'] ?? '',
                $item['operatorName']  ?? '',
            ];
            foreach ( $candidates as $name ) {
                if ( $name !== '' && str_contains( strtolower( $name ), $operator_lc ) ) {
                    return true;
                }
            }
            return false;
        } );
        $raw = array_values( $raw );
    }

    // When an operator filter is active, return all matched products (no cap).
    $items_to_process = $operator !== '' ? $raw : array_slice( $raw, 0, $limit );

    $channel = (string) get_option( 'bti_bokun_channel_uuid', '' );
    $tours   = [];
    foreach ( $items_to_process as $item ) {
        $tour = BTI_Bokun_API::normalise_activity( $item );

        // Build booking URL — routes through our product view page if it exists
        if ( $tour['id'] ) {
            $tour['booking_url'] = bti_tour_product_url( $tour['id'], $channel );
        }

        // Fetch next availability for this tour (1 slot)
        if ( $tour['id'] ) {
            $avail = $api->get_upcoming_availability( $tour['id'], 1, $currency, $lang );
            $tour['next_available'] = bti_parse_bokun_availability( $avail );
        } else {
            $tour['next_available'] = '';
        }

        $tours[] = $tour;
    }

    return $tours;
}

/**
 * Returns all experiences owned by this vendor in Bokun (Experiences → Experiences Overview).
 * Uses active-ids + individual activity fetches so every published experience is included.
 *
 * @param string $currency  ISO currency code.
 * @param string $lang      Language code.
 * @return array[]
 */
function bti_get_own_bokun_tours( string $currency = 'ISK', string $lang = 'EN' ): array {
    $api       = new BTI_Bokun_API();
    $vendor_id = (int) get_option( 'bti_bokun_vendor_id', 0 );

    if ( ! $api->is_configured() ) {
        return [];
    }

    // Get active-ids — {suppliers:[{supplierId, activityIds:[...]}]}
    // If a vendor ID is configured, only use IDs from that specific supplier (your own products).
    // Otherwise fall back to all active IDs across all suppliers.
    $id_response = $api->get_active_ids();
    $ids_to_fetch = [];

    if ( isset( $id_response['suppliers'] ) && is_array( $id_response['suppliers'] ) ) {
        foreach ( $id_response['suppliers'] as $supplier ) {
            if ( $vendor_id > 0 && (int) ( $supplier['supplierId'] ?? 0 ) !== $vendor_id ) {
                continue; // Skip other operators' products when a vendor ID is configured.
            }
            foreach ( (array) ( $supplier['activityIds'] ?? [] ) as $id ) {
                $ids_to_fetch[] = (int) $id;
            }
        }
    }

    $channel = (string) get_option( 'bti_bokun_channel_uuid', '' );
    $tours   = [];

    // Fetch each activity individually — these are cached per-ID for 1 hour.
    foreach ( $ids_to_fetch as $id ) {
        $item = $api->get_activity( $id, $currency, $lang );
        if ( ! is_array( $item ) ) {
            continue;
        }

        $tour = BTI_Bokun_API::normalise_activity( $item );

        if ( $tour['id'] ) {
            $tour['booking_url'] = bti_tour_product_url( $tour['id'], $channel );
        }

        if ( $tour['id'] ) {
            $avail = $api->get_upcoming_availability( $tour['id'], 1, $currency, $lang );
            $tour['next_available'] = bti_parse_bokun_availability( $avail );
        } else {
            $tour['next_available'] = '';
        }

        $tours[] = $tour;
    }

    return $tours;
}

/**
 * Returns normalised tour cards for a specific Bokun Product List.
 * Product Lists are curated in Bokun admin → Settings → Product Lists and drive
 * the per-page/per-section tour groupings on the site.
 *
 * Handles multiple response shapes since Bokun's list endpoint returns products
 * under different keys depending on list type / account configuration.
 *
 * @param int    $list_id  Bokun Product List ID.
 * @param string $currency ISO currency code.
 * @param string $lang     Language code.
 * @return array[] Normalised tour cards (empty if list is unset, empty, or unreachable).
 */
function bti_get_bokun_product_list( int $list_id, string $currency = 'ISK', string $lang = 'EN' ): array {
    if ( $list_id <= 0 ) return [];

    $api = new BTI_Bokun_API();
    if ( ! $api->is_configured() ) return [];

    $response = $api->get_product_list( $list_id, $currency, $lang );
    if ( ! is_array( $response ) ) return [];

    // Extract raw activity items OR activity IDs from whichever key Bokun uses.
    $activity_items = [];
    $activity_ids   = [];

    foreach ( [ 'activities', 'items', 'products', 'entries', 'data' ] as $key ) {
        if ( isset( $response[ $key ] ) && is_array( $response[ $key ] ) ) {
            $activity_items = $response[ $key ];
            break;
        }
    }

    // Some endpoints return just an ID list
    if ( empty( $activity_items ) ) {
        foreach ( [ 'activityIds', 'productIds', 'ids' ] as $key ) {
            if ( isset( $response[ $key ] ) && is_array( $response[ $key ] ) ) {
                $activity_ids = array_map( 'intval', $response[ $key ] );
                break;
            }
        }
    }

    // Root-level array fallback
    if ( empty( $activity_items ) && empty( $activity_ids ) && isset( $response[0] ) && is_array( $response[0] ) ) {
        $activity_items = $response;
    }

    // If we only have IDs, hydrate each via the single-activity endpoint (cached per-ID).
    if ( empty( $activity_items ) && ! empty( $activity_ids ) ) {
        foreach ( $activity_ids as $id ) {
            $activity = $api->get_activity( (int) $id, $currency, $lang );
            if ( is_array( $activity ) ) {
                $activity_items[] = $activity;
            }
        }
    }

    // Items may be summary objects with only {id:...} — hydrate when details are missing.
    $channel = (string) get_option( 'bti_bokun_channel_uuid', '' );
    $tours   = [];

    foreach ( $activity_items as $item ) {
        if ( ! is_array( $item ) ) continue;

        // Product-list items wrap the activity: { productCategory, activity: {...} }
        if ( isset( $item['activity'] ) && is_array( $item['activity'] ) ) {
            $item = $item['activity'];
        }

        // If item is just {id, ...sparse}, hydrate fully. Detect by missing title.
        if ( empty( $item['title'] ) && ! empty( $item['id'] ) ) {
            $full = $api->get_activity( (int) $item['id'], $currency, $lang );
            if ( is_array( $full ) ) {
                $item = $full;
            }
        }

        $tour = BTI_Bokun_API::normalise_activity( $item );

        if ( $tour['id'] ) {
            $tour['booking_url'] = bti_tour_product_url( $tour['id'], $channel );
            $avail = $api->get_upcoming_availability( $tour['id'], 1, $currency, $lang );
            $tour['next_available'] = bti_parse_bokun_availability( $avail );
        } else {
            $tour['next_available'] = '';
        }

        $tours[] = $tour;
    }

    return $tours;
}

/**
 * TEMP DEBUG — admin page that inspects a single Bokun activity and shows its
 * keyword / tag / category fields + the full raw JSON response.
 *
 * Access via: WP Admin → Tools → Bokun Activity Inspector
 * Default activity: 8224 (Private Golden Circle Tour). Change via ?aid=XXXX
 * Remove this block once keyword field names are confirmed.
 */
add_action( 'admin_menu', function () {
    add_management_page(
        'Bokun Activity Inspector',
        'Bokun Activity Inspector',
        'manage_options',
        'bti-bokun-activity-inspector',
        'bti_bokun_activity_inspector_page'
    );
} );

function bti_bokun_activity_inspector_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) return;

    $activity_id = isset( $_GET['aid'] ) ? (int) $_GET['aid'] : 8224;

    $api = new BTI_Bokun_API();
    if ( ! $api->is_configured() ) {
        echo '<div class="wrap"><h1>Bokun Activity Inspector</h1><p>API not configured.</p></div>';
        return;
    }

    BTI_Bokun_API::flush_cache(); // always fetch fresh for debug
    $activity = $api->get_activity( $activity_id );

    echo '<div class="wrap"><h1>Bokun Activity Inspector</h1>';
    echo '<p>Inspecting activity ID: <strong>' . esc_html( $activity_id ) . '</strong>'
       . ' (change via <code>?aid=XXXX</code> in URL)</p>';

    if ( ! is_array( $activity ) ) {
        echo '<p style="color:#b32d2e;">Could not fetch this activity.</p></div>';
        return;
    }

    // Top-level keys — useful to see what fields exist at all
    echo '<h2>Top-level field names</h2>';
    echo '<p>Look for anything resembling keywords/tags below:</p>';
    echo '<pre style="background:#f0f0f1; padding:1rem; max-height:300px; overflow:auto;">';
    echo esc_html( implode( "\n", array_keys( $activity ) ) );
    echo '</pre>';

    // Values for every likely keyword / tag / category field
    $likely_fields = [
        'keywords',
        'tags',
        'searchKeywords',
        'metaKeywords',
        'activityCategories',
        'categories',
        'customFields',
        'customAttributes',
        'attributes',
        'labels',
    ];

    echo '<h2>Values in likely keyword/tag fields</h2>';
    echo '<table class="widefat striped"><thead><tr><th>Field</th><th>Value</th></tr></thead><tbody>';
    foreach ( $likely_fields as $f ) {
        $present = array_key_exists( $f, $activity );
        $val     = $activity[ $f ] ?? null;
        echo '<tr>';
        echo '<td><code>' . esc_html( $f ) . '</code>' . ( $present ? '' : ' <em>(not present)</em>' ) . '</td>';
        echo '<td><pre style="margin:0; white-space:pre-wrap;">'
           . esc_html( $present ? print_r( $val, true ) : '—' )
           . '</pre></td>';
        echo '</tr>';
    }
    echo '</tbody></table>';

    // Full raw dump for reference
    echo '<h2>Full raw response</h2>';
    echo '<pre style="background:#1d2327; color:#a7aaad; padding:1rem; max-height:600px; overflow:auto; font-size:0.75rem; white-space:pre-wrap;">';
    echo esc_html( wp_json_encode( $activity, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
    echo '</pre>';

    echo '</div>';
}

/**
 * TEMP DEBUG — admin page that inspects a Bokun Product List response.
 * Shows the raw JSON, top-level keys, and first item's fields so we can
 * confirm how to extract activities from the response.
 *
 * Access via: WP Admin → Tools → Bokun Product List Inspector
 * Default list: the "Private Tours" main list option. Change via ?lid=XXXX
 */
add_action( 'admin_menu', function () {
    add_management_page(
        'Bokun Product List Inspector',
        'Bokun List Inspector',
        'manage_options',
        'bti-bokun-list-inspector',
        'bti_bokun_list_inspector_page'
    );
} );

function bti_bokun_list_inspector_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) return;

    $default_list = (int) get_option( 'bti_bokun_list_private_tours', 0 );
    $list_id      = isset( $_GET['lid'] ) ? (int) $_GET['lid'] : $default_list;

    $api = new BTI_Bokun_API();
    if ( ! $api->is_configured() ) {
        echo '<div class="wrap"><h1>Bokun Product List Inspector</h1><p>API not configured.</p></div>';
        return;
    }

    if ( $list_id <= 0 ) {
        echo '<div class="wrap"><h1>Bokun Product List Inspector</h1>';
        echo '<p>No list ID provided. Pass one with <code>?lid=XXXXX</code> or configure the Private Tours list in Settings → Bokun.</p></div>';
        return;
    }

    BTI_Bokun_API::flush_cache(); // always fetch fresh for debug
    $response = $api->get_product_list( $list_id );

    echo '<div class="wrap"><h1>Bokun Product List Inspector</h1>';
    echo '<p>Inspecting list ID: <strong>' . esc_html( $list_id ) . '</strong>'
       . ' (change via <code>?lid=XXXXX</code> in URL)</p>';

    if ( ! is_array( $response ) ) {
        echo '<p style="color:#b32d2e;">No response returned. Either the list ID is invalid or the API call failed.</p></div>';
        return;
    }

    // Top-level keys
    echo '<h2>Top-level keys</h2>';
    echo '<pre style="background:#f0f0f1; padding:1rem;">';
    echo esc_html( implode( "\n", array_keys( $response ) ) );
    echo '</pre>';

    // Find the items array
    $items_key = null;
    foreach ( [ 'activities', 'items', 'products', 'entries', 'data', 'result', 'results' ] as $k ) {
        if ( isset( $response[ $k ] ) && is_array( $response[ $k ] ) ) {
            $items_key = $k;
            break;
        }
    }

    echo '<h2>Detected items key</h2>';
    echo '<p><code>' . esc_html( $items_key ?? '(none found)' ) . '</code>';
    if ( $items_key ) {
        echo ' — contains <strong>' . count( $response[ $items_key ] ) . '</strong> items';
    }
    echo '</p>';

    // First item keys (so we can see what fields each item has)
    if ( $items_key && ! empty( $response[ $items_key ][0] ) && is_array( $response[ $items_key ][0] ) ) {
        echo '<h2>First item — top-level field names</h2>';
        echo '<pre style="background:#f0f0f1; padding:1rem;">';
        echo esc_html( implode( "\n", array_keys( $response[ $items_key ][0] ) ) );
        echo '</pre>';

        echo '<h2>First item — full JSON</h2>';
        echo '<pre style="background:#1d2327; color:#a7aaad; padding:1rem; max-height:400px; overflow:auto; font-size:0.75rem; white-space:pre-wrap;">';
        echo esc_html( wp_json_encode( $response[ $items_key ][0], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
        echo '</pre>';
    }

    // Full raw response
    echo '<h2>Full raw response</h2>';
    echo '<pre style="background:#1d2327; color:#a7aaad; padding:1rem; max-height:600px; overflow:auto; font-size:0.75rem; white-space:pre-wrap;">';
    echo esc_html( wp_json_encode( $response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
    echo '</pre>';

    echo '</div>';
}

/**
 * Parse a Bokun upcoming-availabilities response into a human-readable date string.
 *
 * @param array|null $avail Raw response from get_upcoming_availability().
 * @return string  e.g. "Available: 26 Mar 2025" or ''
 */
function bti_parse_bokun_availability( ?array $avail ): string {
    if ( ! is_array( $avail ) || empty( $avail ) ) return '';

    // Response may be a list or a single wrapped object
    $slot = isset( $avail[0] ) ? $avail[0] : $avail;
    if ( ! is_array( $slot ) ) return '';

    // Bokun search API returns a pre-formatted localizedDate e.g. "Mon 13.Apr'26"
    $localized = $slot['localizedDate'] ?? '';
    if ( ! empty( $localized ) && is_string( $localized ) ) {
        return $localized;
    }

    // Common keys Bokun uses for the date — guard against nested arrays
    $raw = $slot['date'] ?? $slot['startDate'] ?? $slot['startTimeIso'] ?? $slot['availabilityDate'] ?? '';
    if ( is_array( $raw ) ) {
        $raw = $raw['date'] ?? $raw['value'] ?? $raw['startDate'] ?? reset( $raw ) ?? '';
    }
    $date_val = (string) $raw;

    if ( ! $date_val ) return '';

    // Bokun often returns dates as Unix timestamps in milliseconds
    if ( is_numeric( $date_val ) ) {
        $ts = (int) round( (float) $date_val / 1000 );
    } else {
        $ts = strtotime( $date_val );
    }

    if ( ! $ts || $ts <= 0 ) return '';

    return gmdate( 'j M Y', $ts );
}

// ============================================================
// Breadcrumb Hierarchy
// ============================================================

/**
 * Returns the metadata for each Level-2 breadcrumb category.
 * Keys are category slugs; values carry the human-readable label
 * and the path (relative to home_url) used to build the link.
 *
 * Add or rename entries here whenever the site's top-level nav changes.
 *
 * @return array<string, array{label: string, path: string}>
 */
function bti_breadcrumb_categories(): array {
    return [
        'private-tour'             => [ 'label' => __( 'Private Tours',             'bti-travel' ), 'path' => '/private-tours' ],
        'tailor-made'              => [ 'label' => __( 'Tailor Made',               'bti-travel' ), 'path' => '/tailor-made' ],
        'mini-bus-day'             => [ 'label' => __( 'Mini Bus Day Tours',        'bti-travel' ), 'path' => '/mini-bus-day' ],
        'northern-lights'          => [ 'label' => __( 'Northern Lights Tours',     'bti-travel' ), 'path' => '/northern-lights' ],
        'private-airport-transfer' => [ 'label' => __( 'Private Airport Transfer',  'bti-travel' ), 'path' => '/private-airport-transfer' ],
    ];
}

/**
 * Resolve the Level-2 category slug from a normalised Bokun tour array.
 *
 * Maps the `badge` string produced by BTI_Bokun_API::normalise_activity()
 * (which itself comes from Bokun's activityCategories enum) to one of the
 * site's own category slugs. Falls back to 'private-tour'.
 *
 * Extend $map below as new Bokun category strings are discovered.
 *
 * @param  array  $tour  Normalised tour from BTI_Bokun_API::normalise_activity().
 * @return string        Category slug (key in bti_breadcrumb_categories()).
 */
function bti_tour_category_slug( array $tour ): string {
    $badge = strtolower( trim( $tour['badge'] ?? '' ) );

    $map = [
        // Northern Lights variants
        'northern lights'           => 'northern-lights',
        'northern-lights'           => 'northern-lights',
        'northern light'            => 'northern-lights',

        // Tailor Made variants
        'tailor made'               => 'tailor-made',
        'tailor-made'               => 'tailor-made',
        'customized tour'           => 'tailor-made',

        // Mini Bus variants
        'minibus'                   => 'mini-bus-day',
        'mini bus'                  => 'mini-bus-day',
        'mini-bus'                  => 'mini-bus-day',
        'minibus day tour'          => 'mini-bus-day',
        'day tour'                  => 'mini-bus-day',

        // Airport Transfer variants
        'airport transfer'          => 'private-airport-transfer',
        'airport-transfer'          => 'private-airport-transfer',
        'private airport transfer'  => 'private-airport-transfer',
        'transfer'                  => 'private-airport-transfer',
    ];

    return $map[ $badge ] ?? 'private-tour';
}

// ============================================================
// Theme Setup
// ============================================================
function bti_travel_setup() {
    load_theme_textdomain( 'bti-travel', get_template_directory() . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );

    add_image_size( 'bti-hero',    1920, 900, true );
    add_image_size( 'bti-card',    600,  450, true );
    add_image_size( 'bti-tile',    480,  640, true );
    add_image_size( 'bti-thumb',   300,  200, true );

    register_nav_menus( [
        'primary'        => __( 'Primary Navigation',    'bti-travel' ),
        'footer_explore' => __( 'Footer – Explore',      'bti-travel' ),
        'footer_company' => __( 'Footer – Company',      'bti-travel' ),
    ] );
}
add_action( 'after_setup_theme', 'bti_travel_setup' );

// ============================================================
// Enqueue Styles & Scripts
// ============================================================
function bti_travel_scripts() {
    $ver = wp_get_theme()->get( 'Version' );

    wp_enqueue_style( 'bti-style',  get_stylesheet_uri(), [], $ver );
    wp_enqueue_style( 'bti-fonts',  'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Inter:wght@300;400;500;600&display=swap', [], null );
    wp_enqueue_style( 'swiper',     'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css', [], '12' );
    wp_enqueue_style( 'bti-main',   get_template_directory_uri() . '/dist/css/main.min.css', [ 'bti-style', 'swiper' ], $ver );

    // Bootstrap JS + Swiper JS (loaded before theme JS)
    wp_enqueue_script( 'bootstrap', get_template_directory_uri() . '/dist/js/bootstrap.bundle.min.js', [], '5.3', true );
    wp_enqueue_script( 'swiper',    'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js', [], '12', true );
    wp_enqueue_script( 'bti-main',  get_template_directory_uri() . '/dist/js/main.min.js', [ 'bootstrap', 'swiper' ], $ver, true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    wp_localize_script( 'bti-main', 'btiTravel', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'bti_travel_nonce' ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'bti_travel_scripts' );

// ============================================================
// Content Width
// ============================================================
function bti_travel_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'bti_travel_content_width', 1200 );
}
add_action( 'after_setup_theme', 'bti_travel_content_width', 0 );

// ============================================================
// Widgets
// ============================================================
function bti_travel_widgets_init() {
    $defaults = [
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ];

    register_sidebar( array_merge( $defaults, [
        'name'        => __( 'Blog Sidebar', 'bti-travel' ),
        'id'          => 'sidebar-blog',
        'description' => __( 'Widgets shown on blog posts and archive pages.', 'bti-travel' ),
    ] ) );

    register_sidebar( array_merge( $defaults, [
        'name'        => __( 'Footer Column 1', 'bti-travel' ),
        'id'          => 'footer-1',
    ] ) );

    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Footer Column 2', 'bti-travel' ),
        'id'   => 'footer-2',
    ] ) );

    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Footer Column 3', 'bti-travel' ),
        'id'   => 'footer-3',
    ] ) );
}
add_action( 'widgets_init', 'bti_travel_widgets_init' );

// ============================================================
// Custom Excerpt
// ============================================================
function bti_travel_excerpt_length( $length ) {
    return is_admin() ? $length : 20;
}
add_filter( 'excerpt_length', 'bti_travel_excerpt_length' );

function bti_travel_excerpt_more() {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'bti_travel_excerpt_more' );

// ============================================================
// Body class: legal/policy pages (Cancellation, Terms, Cookies)
// Permanent header (no scroll effects) + simple breadcrumb layout
// ============================================================
function bti_travel_legal_body_class( $classes ) {
    if ( is_page_template( [ 'page-cancellation.php', 'page-terms.php', 'page-cookies.php' ] ) ) {
        $classes[] = 'legal-page';
    }
    return $classes;
}
add_filter( 'body_class', 'bti_travel_legal_body_class' );

// ============================================================
// Helper: Get Breadcrumbs
// ============================================================
function bti_travel_breadcrumbs() {
    if ( is_front_page() ) return;
    echo '<nav class="breadcrumbs container" aria-label="' . esc_attr__( 'Breadcrumb', 'bti-travel' ) . '">';
    echo '<a href="' . esc_url( home_url() ) . '">' . esc_html__( 'Home', 'bti-travel' ) . '</a>';
    echo '<span class="sep" aria-hidden="true">/</span>';
    if ( is_category() ) {
        echo '<span>' . single_cat_title( '', false ) . '</span>';
    } elseif ( is_singular() ) {
        echo '<span>' . get_the_title() . '</span>';
    } elseif ( is_search() ) {
        echo '<span>' . esc_html__( 'Search Results', 'bti-travel' ) . '</span>';
    } elseif ( is_404() ) {
        echo '<span>' . esc_html__( '404 – Not Found', 'bti-travel' ) . '</span>';
    } elseif ( is_archive() ) {
        echo '<span>' . get_the_archive_title() . '</span>';
    }
    echo '</nav>';
}

// ============================================================
// Helper: Pagination
// ============================================================
function bti_travel_pagination() {
    $args = [
        'prev_text' => '&larr;',
        'next_text' => '&rarr;',
        'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'bti-travel' ) . ' </span>',
    ];
    the_posts_pagination( $args );
}

// ============================================================
// Clean up wp_head
// ============================================================
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

// ============================================================
// Custom Post Type: Tours
// ============================================================
function bti_travel_register_post_types() {
    register_post_type( 'tour', [
        'label'               => __( 'Tours', 'bti-travel' ),
        'labels'              => [
            'name'          => __( 'Tours',    'bti-travel' ),
            'singular_name' => __( 'Tour',     'bti-travel' ),
            'add_new_item'  => __( 'Add Tour', 'bti-travel' ),
            'edit_item'     => __( 'Edit Tour','bti-travel' ),
        ],
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => [ 'slug' => 'tours' ],
        'menu_icon'           => 'dashicons-palmtree',
        'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'show_in_rest'        => true,
    ] );

    register_post_type( 'bti_faq', [
        'label'        => __( 'FAQs', 'bti-travel' ),
        'labels'       => [
            'name'          => __( 'FAQs',         'bti-travel' ),
            'singular_name' => __( 'FAQ',          'bti-travel' ),
            'add_new'       => __( 'Add New FAQ',  'bti-travel' ),
            'add_new_item'  => __( 'Add New FAQ',  'bti-travel' ),
            'edit_item'     => __( 'Edit FAQ',     'bti-travel' ),
            'all_items'     => __( 'All FAQs',     'bti-travel' ),
            'menu_name'     => __( 'FAQs',         'bti-travel' ),
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-editor-help',
        'supports'     => [ 'title', 'editor', 'page-attributes' ],
        'has_archive'  => false,
        'rewrite'      => false,
        'show_in_rest' => true,
    ] );

    register_post_type( 'bti_guide', [
        'label'        => __( 'Guides', 'bti-travel' ),
        'labels'       => [
            'name'          => __( 'Guides',         'bti-travel' ),
            'singular_name' => __( 'Guide',          'bti-travel' ),
            'add_new'       => __( 'Add New Guide', 'bti-travel' ),
            'add_new_item'  => __( 'Add New Guide', 'bti-travel' ),
            'edit_item'     => __( 'Edit Guide',    'bti-travel' ),
            'all_items'     => __( 'All Guides',    'bti-travel' ),
            'menu_name'     => __( 'Guides',         'bti-travel' ),
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-groups',
        'supports'     => [ 'title', 'editor', 'thumbnail', 'page-attributes' ],
        'has_archive'  => false,
        'rewrite'      => false,
        'show_in_rest' => true,
    ] );

    register_post_type( 'destination', [
        'label'       => __( 'Destinations', 'bti-travel' ),
        'labels'      => [
            'name'          => __( 'Destinations',    'bti-travel' ),
            'singular_name' => __( 'Destination',     'bti-travel' ),
            'add_new_item'  => __( 'Add Destination', 'bti-travel' ),
            'edit_item'     => __( 'Edit Destination','bti-travel' ),
        ],
        'public'      => true,
        'has_archive' => true,
        'rewrite'     => [ 'slug' => 'destinations' ],
        'menu_icon'   => 'dashicons-location-alt',
        'supports'    => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'show_in_rest'=> true,
    ] );
}
add_action( 'init', 'bti_travel_register_post_types' );

// ============================================================
// Custom Taxonomy: Regions
// ============================================================
function bti_travel_register_taxonomies() {
    register_taxonomy( 'region', [ 'tour', 'destination' ], [
        'label'        => __( 'Regions', 'bti-travel' ),
        'rewrite'      => [ 'slug' => 'region' ],
        'hierarchical' => true,
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'bti_travel_register_taxonomies' );

// ============================================================
// AJAX: Newsletter Signup
// ============================================================
function bti_travel_newsletter_signup() {
    check_ajax_referer( 'bti_travel_nonce', 'nonce' );
    $email = sanitize_email( $_POST['email'] ?? '' );
    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => __( 'Please enter a valid email address.', 'bti-travel' ) ] );
    }
    // Hook into your email provider here
    wp_send_json_success( [ 'message' => __( 'Thank you for subscribing!', 'bti-travel' ) ] );
}
add_action( 'wp_ajax_bti_newsletter',        'bti_travel_newsletter_signup' );
add_action( 'wp_ajax_nopriv_bti_newsletter', 'bti_travel_newsletter_signup' );
