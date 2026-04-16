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
 * @return array[]
 */
function bti_get_bokun_tours( int $limit = 3, string $currency = 'ISK', string $lang = 'EN' ): array {
    $api = new BTI_Bokun_API();
    if ( ! $api->is_configured() ) {
        return [];
    }

    $response = $api->get_activities( 1, max( $limit, 12 ), $currency, $lang );
    $raw      = BTI_Bokun_API::extract_items( $response );

    $channel = (string) get_option( 'bti_bokun_channel_uuid', '' );
    $tours   = [];
    foreach ( array_slice( $raw, 0, $limit ) as $item ) {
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
