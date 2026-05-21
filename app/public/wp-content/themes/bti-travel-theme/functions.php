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
            // Prefer Bokun's configured "Availability Rules" (e.g.
            // "All Year" / "1 Sep – 30 Oct"); fall back to deriving from
            // upcoming slots when rule data isn't exposed on the payload.
            $tour['next_available'] = bti_resolve_tour_availability_label(
                $tour, $api, $currency, $lang
            );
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
            // Prefer Bokun's configured "Availability Rules" (e.g.
            // "All Year" / "1 Sep – 30 Oct"); fall back to deriving from
            // upcoming slots when rule data isn't exposed on the payload.
            $tour['next_available'] = bti_resolve_tour_availability_label(
                $tour, $api, $currency, $lang
            );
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
            // Prefer Bokun's configured "Availability Rules" (e.g.
            // "All Year" / "1 Sep – 30 Oct"); fall back to deriving from
            // upcoming slots when rule data isn't exposed on the payload.
            $tour['next_available'] = bti_resolve_tour_availability_label(
                $tour, $api, $currency, $lang
            );
        } else {
            $tour['next_available'] = '';
        }

        $tours[] = $tour;
    }

    return $tours;
}

/**
 * Convert a Bokun date value (ISO string, millisecond timestamp, or nested
 * {date|value}) into a Unix timestamp (seconds). Returns 0 if unusable.
 */
function bti_bokun_to_timestamp( mixed $val ): int {
    if ( is_array( $val ) ) {
        $val = $val['date'] ?? $val['value'] ?? $val['iso'] ?? reset( $val ) ?? '';
    }
    $s = (string) $val;
    if ( $s === '' ) return 0;
    $ts = is_numeric( $s ) ? (int) round( (float) $s / 1000 ) : (int) strtotime( $s );
    return $ts > 0 ? $ts : 0;
}

/**
 * Parse Bokun "Availability Rules" config off a raw activity payload into
 * the same human-readable label rendered in admin. Returns empty when no
 * usable signal is present (caller should then fall back to the upcoming-
 * slots range derivation).
 *
 * Bokun's REST API does not expose the admin Availability Rules array
 * directly. Instead the activity payload carries inferred signals:
 *   - scheduleType           : "RECURRING" | "ONE_TIME" | ...
 *   - hasOpeningHours        : bool
 *   - defaultOpeningHours    : object | null
 *   - seasonalOpeningHours[] : array of seasonal windows (may carry dates)
 *
 * Mapping (matches the admin dropdown "Select the type of availability rule"):
 *   RECURRING + no seasonal restriction          → "All Year"
 *   RECURRING + seasonalOpeningHours[…]          → month/date range from season
 *   ONE_TIME (or single-date rule shape)         → specific date
 */
function bti_parse_bokun_availability_rules( ?array $raw ): string {
    if ( ! is_array( $raw ) ) return '';

    $fmt_date = function ( $val, string $format = 'j M' ): string {
        $ts = bti_bokun_to_timestamp( $val );
        return $ts > 0 ? gmdate( $format, $ts ) : '';
    };

    $schedule = strtoupper( (string) ( $raw['scheduleType'] ?? '' ) );
    $seasonal = $raw['seasonalOpeningHours'] ?? [];
    $seasonal = is_array( $seasonal ) ? $seasonal : [];

    // ── Seasonal windows present → derive range from them ─────────────
    if ( ! empty( $seasonal ) ) {
        $months = [];
        $starts = [];
        $ends   = [];

        foreach ( $seasonal as $season ) {
            if ( ! is_array( $season ) ) continue;

            // Date-bounded seasons.
            $s = $season['startDate'] ?? $season['fromDate'] ?? $season['validFrom'] ?? null;
            $e = $season['endDate']   ?? $season['toDate']   ?? $season['validTo']   ?? null;
            if ( $s ) $starts[] = bti_bokun_to_timestamp( $s );
            if ( $e ) $ends[]   = bti_bokun_to_timestamp( $e );

            // Month-based seasons.
            foreach ( (array) ( $season['months'] ?? [] ) as $m ) {
                $months[] = (int) $m;
            }
            // Bokun sometimes uses startMonth/endMonth on a season entry.
            if ( isset( $season['startMonth'], $season['endMonth'] ) ) {
                $a = (int) $season['startMonth'];
                $b = (int) $season['endMonth'];
                if ( $a >= 1 && $b >= 1 ) {
                    if ( $a <= $b ) {
                        for ( $i = $a; $i <= $b; $i++ ) $months[] = $i;
                    } else {
                        for ( $i = $a; $i <= 12; $i++ ) $months[] = $i;
                        for ( $i = 1;  $i <= $b;  $i++ ) $months[] = $i;
                    }
                }
            }
        }

        $starts = array_filter( $starts );
        $ends   = array_filter( $ends );

        if ( $starts && $ends ) {
            $from_s = $fmt_date( min( $starts ) );
            $to_s   = $fmt_date( max( $ends ) );
            if ( $from_s && $to_s ) return "$from_s – $to_s";
        }

        if ( ! empty( $months ) ) {
            $nums = array_values( array_unique( array_map( 'intval', $months ) ) );
            sort( $nums );
            if ( count( $nums ) >= 12 ) return __( 'All Year', 'bti-travel' );

            $names = array_map(
                static fn( int $m ) => gmdate( 'M', mktime( 0, 0, 0, $m, 1, 2000 ) ),
                $nums
            );
            if ( count( $names ) === 1 ) return $names[0];
            return $names[0] . ' – ' . end( $names );
        }
        // Seasonal block present but no parseable info — fall through.
    }

    // NOTE: Bokun sets `scheduleType: RECURRING` on every product regardless
    // of which admin rule was chosen ("repeat weekly" vs "happen between
    // selected dates"), so we can't infer the rule type from that field.
    // For RECURRING tours we fall through to the slot-based derivation,
    // which correctly distinguishes year-round vs bounded windows.

    // ── One-time scheduling → specific calendar date ──────────────────
    if ( $schedule === 'ONE_TIME' || $schedule === 'SINGLE_DATE' ) {
        $date_v = $raw['startDate'] ?? $raw['date'] ?? $raw['specificDate'] ?? null;
        $d      = $fmt_date( $date_v, 'j M Y' );
        if ( $d !== '' ) return $d;
    }

    return '';
}

/**
 * Curated list of Bokun product externalIds that are configured in admin
 * to run year-round. Bokun's REST API doesn't expose which admin rule
 * type ("repeat weekly" vs "happen between selected dates") is selected,
 * so these IDs short-circuit the inference and render "All Year" directly.
 *
 * Filterable via `bti_year_round_external_ids` for plugin overrides.
 */
function bti_year_round_external_ids(): array {
    static $ids = [
        'BTI002', 'BTI006', 'BTI007', 'BTI008', 'BTI009',
        'BTI010', 'BTI011', 'BTI013', 'BTI014', 'BTI018',
        'BTI019', 'BTI020', 'BTI021', 'BTI022', 'BTI023',
        'BTI024', 'BTI025',
    ];
    return (array) apply_filters( 'bti_year_round_external_ids', $ids );
}

/**
 * Per-product availability label overrides keyed by Bokun externalId.
 *
 * Use this when Bokun's API returns slots that don't match the admin
 * "Availability Rules" config (e.g. an overlapping recurring rule
 * extends availability past a bounded date-range rule). Values here
 * win over the year-round allowlist, the rules parser, and the
 * slot-derived range.
 *
 * Filterable via `bti_tour_availability_label_overrides`.
 */
function bti_tour_availability_label_overrides(): array {
    $overrides = [
        'BTI016' => __( 'May – Oct 2026', 'bti-travel' ),
    ];
    return (array) apply_filters( 'bti_tour_availability_label_overrides', $overrides );
}

/**
 * Resolve the availability label shown on a tour card. Order of preference:
 *   1. Explicit per-product label overrides (highest priority)
 *   2. Curated year-round externalId allowlist  → "All Year"
 *   3. Bokun "Availability Rules" config off the activity payload
 *   4. Derived range from upcoming-availability slots (fallback)
 * The detailed activity is fetched on demand for search-API results which
 * arrive without rule data. Both API calls are transient-cached.
 */
function bti_resolve_tour_availability_label(
    array $tour,
    BTI_Bokun_API $api,
    string $currency,
    string $lang
): string {
    $overrides  = bti_tour_availability_label_overrides();
    $year_round = bti_year_round_external_ids();

    $check_external = static function ( string $ext ) use ( $overrides, $year_round ): string {
        if ( $ext === '' ) return '';
        if ( isset( $overrides[ $ext ] ) ) {
            return (string) $overrides[ $ext ];
        }
        if ( in_array( $ext, $year_round, true ) ) {
            return __( 'All Year', 'bti-travel' );
        }
        return '';
    };

    // 1. Override / allowlist check on data we already have.
    $external = (string) ( $tour['raw']['externalId'] ?? '' );
    $matched  = $check_external( $external );
    if ( $matched !== '' ) return $matched;

    // 2. Rules off the data we already have.
    $label = bti_parse_bokun_availability_rules( $tour['raw'] ?? null );
    if ( $label !== '' ) return $label;

    $id = (int) ( $tour['id'] ?? 0 );
    if ( $id <= 0 ) return '';

    // 3. Hydrate the full activity (search API responses don't carry rules
    //    or externalId), then re-check both signals.
    $detail   = $api->get_activity( $id, $currency, $lang );
    $external = (string) ( $detail['externalId'] ?? $external );
    $matched  = $check_external( $external );
    if ( $matched !== '' ) return $matched;

    $label = bti_parse_bokun_availability_rules( $detail );
    if ( $label !== '' ) return $label;

    // 4. Final fallback: derive from upcoming slots.
    $avail = $api->get_upcoming_availability( $id, 2000, $currency, $lang );
    return bti_parse_bokun_availability_range( $avail );
}

/**
 * Extract a Unix timestamp (seconds) from a single Bokun availability slot.
 *
 * Bokun returns slot dates under various keys and shapes (millis, ISO,
 * pre-localized string). Returns 0 when no usable date is found.
 */
function bti_bokun_slot_timestamp( mixed $slot ): int {
    if ( ! is_array( $slot ) ) return 0;

    $raw = $slot['date'] ?? $slot['startDate'] ?? $slot['startTimeIso'] ?? $slot['availabilityDate'] ?? '';
    if ( is_array( $raw ) ) {
        $raw = $raw['date'] ?? $raw['value'] ?? $raw['startDate'] ?? reset( $raw ) ?? '';
    }
    $date_val = (string) $raw;
    if ( $date_val === '' ) return 0;

    if ( is_numeric( $date_val ) ) {
        // Bokun often returns millisecond timestamps.
        $ts = (int) round( (float) $date_val / 1000 );
    } else {
        $ts = (int) strtotime( $date_val );
    }
    return $ts > 0 ? $ts : 0;
}

/**
 * Parse a Bokun upcoming-availabilities response into a season label:
 *   - "All Year"            — slots cover all 12 months (or span ≥ 330 days)
 *   - "Sep 2026"            — single-month window
 *   - "Sep – Nov 2026"      — multi-month, single calendar year
 *   - "Sep 2026 – Apr 2027" — multi-month, crosses calendar years
 *   - ""                    — no usable data
 */
function bti_parse_bokun_availability_range( ?array $avail ): string {
    if ( ! is_array( $avail ) || empty( $avail ) ) return '';

    $slots = isset( $avail[0] ) ? $avail : [ $avail ];

    $timestamps  = [];
    $months_seen = [];
    foreach ( $slots as $slot ) {
        $ts = bti_bokun_slot_timestamp( $slot );
        if ( $ts > 0 ) {
            $timestamps[]                            = $ts;
            $months_seen[ (int) gmdate( 'n', $ts ) ] = true;
        }
    }

    if ( empty( $timestamps ) ) return '';

    $from_ts   = min( $timestamps );
    $to_ts     = max( $timestamps );
    $span_days = (int) floor( ( $to_ts - $from_ts ) / DAY_IN_SECONDS );

    // Year-round when every calendar month is hit OR the span is ~11+ months
    // (the latter catches high-frequency tours whose fetched window doesn't
    // reach 12 distinct months but clearly runs all year).
    if ( count( $months_seen ) >= 12 || $span_days >= 330 ) {
        return __( 'All Year', 'bti-travel' );
    }

    $from_month = gmdate( 'M', $from_ts );
    $to_month   = gmdate( 'M', $to_ts );
    $from_year  = gmdate( 'Y', $from_ts );
    $to_year    = gmdate( 'Y', $to_ts );

    if ( $from_month === $to_month && $from_year === $to_year ) {
        return "$from_month $from_year";
    }
    if ( $from_year === $to_year ) {
        return "$from_month – $to_month $to_year";
    }
    return "$from_month $from_year – $to_month $to_year";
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
// Image helper: prefer WebP sibling when one exists on disk.
// Pass the original .jpg/.png URL — returns the .webp URL if a sibling
// file lives next to the original, otherwise returns the URL unchanged.
// Sibling existence is cached per request to avoid repeat file_exists calls.
// ============================================================
function bti_webp_url( string $url ): string {
    static $cache = [];
    if ( isset( $cache[ $url ] ) ) return $cache[ $url ];

    // Only swap real raster originals.
    if ( ! preg_match( '/\.(jpe?g|png)$/i', $url, $m ) ) {
        return $cache[ $url ] = $url;
    }

    $theme_uri  = get_template_directory_uri();
    $theme_path = get_template_directory();

    // Only act on URLs that live inside this theme.
    if ( strpos( $url, $theme_uri ) !== 0 ) {
        return $cache[ $url ] = $url;
    }

    $rel      = substr( $url, strlen( $theme_uri ) );
    $webp_url = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $url );
    $webp_rel = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $rel );
    // rawurldecode handles filenames with spaces stored URL-encoded in templates.
    $webp_abs = $theme_path . rawurldecode( $webp_rel );

    return $cache[ $url ] = file_exists( $webp_abs ) ? $webp_url : $url;
}

// ============================================================
// Preload the LCP hero image on pages that render an ACF image hero.
// Skipped on pages whose hero is a <video> (hero-static.php video maps).
// Kept in sync manually with template-parts/sections/hero-static.php.
// ============================================================
function bti_preload_hero_image(): void {
    if ( ! is_page() ) return;

    $tpl  = (string) get_page_template_slug( get_the_ID() );
    $slug = (string) get_post_field( 'post_name', get_the_ID() );

    // Pages whose hero is a background video — no image to preload.
    $video_templates = [
        'page-private-tours.php', 'page-minibus-day-tours.php',
        'page-northern-lights.php', 'page-private-airport-transfer.php',
        'page-tailor-made-tours.php', 'page-faq.php', 'page-about.php',
    ];
    $video_slugs = [
        'private-tours', 'minibus-day-tours', 'northern-lights',
        'private-airport-transfer', 'tailor-made-tours', 'faq', 'about',
    ];
    if ( in_array( $tpl, $video_templates, true ) || in_array( $slug, $video_slugs, true ) ) {
        return;
    }

    if ( ! function_exists( 'get_field' ) ) return;
    $bg  = get_field( 'hero_bg_image' );
    $url = is_array( $bg ) ? ( $bg['url'] ?? '' ) : '';
    if ( ! $url ) return;

    // Swap to WebP sibling if one exists in the theme.
    $url = bti_webp_url( $url );

    printf(
        "<link rel=\"preload\" as=\"image\" href=\"%s\" fetchpriority=\"high\">\n",
        esc_url( $url )
    );
}
// Run early in wp_head so the browser sees the preload before stylesheets.
add_action( 'wp_head', 'bti_preload_hero_image', 2 );

// ============================================================
// SEO — meta description fallback + JSON-LD structured data
// ============================================================
// Single source of truth for brand/contact data referenced by JSON-LD.
// Update here if the company moves or the phone/social URLs change.
function bti_seo_brand(): array {
    return [
        'name'        => 'Back to Iceland Travel',
        'email'       => 'info@btitravel.is',
        'phone'       => '+354-789-6355',
        'logo'        => get_template_directory_uri() . '/images/logo-BTItravel-black-text.png',
        'description' => __( 'Family-run Iceland tour operator offering private tours, tailor-made trips, mini-bus day tours, Northern Lights excursions and private airport transfers.', 'bti-travel' ),
        'social'      => [
            'https://www.facebook.com/BacktoIcelandtravel/',
            'https://www.instagram.com/backtoiceland/',
            'https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html',
        ],
        'locality'    => 'Reykjavík',
        'country'     => 'IS',
        // Reviews badge shown in the hero ("4.9 / 1,000+"). Keep in sync with the UI copy.
        'rating'      => [ 'value' => '4.9', 'count' => 1000 ],
    ];
}

// ── Meta description fallback ───────────────────────────────────
// AIOSEO/Yoast emit their own <meta name="description"> when configured.
// This hook fills the gap when no SEO plugin has set one for the current
// page. Implemented via output buffering on wp_head so the check is reliable
// regardless of which plugin runs first.
function bti_seo_fallback_description(): string {
    $desc = '';

    if ( is_front_page() ) {
        $desc = (string) get_bloginfo( 'description' );
        if ( ! $desc ) {
            $brand = bti_seo_brand();
            $desc  = $brand['description'];
        }
    } elseif ( is_singular() ) {
        if ( function_exists( 'get_field' ) ) {
            $desc = (string) get_field( 'hero_subheading' );
        }
        if ( ! $desc ) {
            $desc = (string) get_the_excerpt();
        }
        if ( ! $desc ) {
            $desc = wp_strip_all_tags( get_the_content() );
        }
    } elseif ( is_archive() || is_post_type_archive() || is_tax() ) {
        $desc = (string) get_the_archive_description();
    }

    $desc = wp_strip_all_tags( $desc );
    $desc = preg_replace( '/\s+/', ' ', $desc );
    $desc = trim( (string) $desc );

    if ( mb_strlen( $desc ) > 160 ) {
        $desc = rtrim( mb_substr( $desc, 0, 157 ) ) . '…';
    }
    return $desc;
}

// Start a wp_head buffer first thing so we can inspect what other plugins emit.
function bti_seo_buffer_start(): void { ob_start(); }
add_action( 'wp_head', 'bti_seo_buffer_start', 0 );

// Inject a fallback meta description only if no other plugin already emitted one.
function bti_seo_buffer_flush(): void {
    $head = ob_get_clean();
    if ( $head === false ) return;

    if ( ! preg_match( '/<meta[^>]+name=["\']description["\']/i', $head ) ) {
        $desc = bti_seo_fallback_description();
        if ( $desc !== '' ) {
            $head .= "\n<meta name=\"description\" content=\"" . esc_attr( $desc ) . "\">\n";
        }
    }
    echo $head;
}
add_action( 'wp_head', 'bti_seo_buffer_flush', PHP_INT_MAX );

// ── JSON-LD: helper to emit a script tag ────────────────────────
function bti_seo_emit_jsonld( array $data ): void {
    echo "\n<script type=\"application/ld+json\">"
        . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
        . "</script>\n";
}

// ── JSON-LD: TravelAgency (Organization) on every page ──────────
// Attaches AggregateRating so star ratings can show in SERP everywhere.
function bti_seo_jsonld_organization(): void {
    $b    = bti_seo_brand();
    $home = home_url( '/' );

    $data = [
        '@context'    => 'https://schema.org',
        '@type'       => 'TravelAgency',
        '@id'         => $home . '#organization',
        'name'        => $b['name'],
        'url'         => $home,
        'logo'        => $b['logo'],
        'image'       => $b['logo'],
        'description' => $b['description'],
        'sameAs'      => $b['social'],
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => $b['locality'],
            'addressCountry'  => $b['country'],
        ],
        'contactPoint' => [
            '@type'             => 'ContactPoint',
            'telephone'         => $b['phone'],
            'email'             => $b['email'],
            'contactType'       => 'customer service',
            'availableLanguage' => [ 'English' ],
        ],
        'aggregateRating' => [
            '@type'       => 'AggregateRating',
            'ratingValue' => $b['rating']['value'],
            'reviewCount' => $b['rating']['count'],
            'bestRating'  => '5',
            'worstRating' => '1',
        ],
    ];

    bti_seo_emit_jsonld( $data );
}
add_action( 'wp_head', 'bti_seo_jsonld_organization', 30 );

// ── JSON-LD: WebSite + SearchAction on home only ────────────────
function bti_seo_jsonld_website(): void {
    if ( ! is_front_page() ) return;

    $home = home_url( '/' );
    $data = [
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        '@id'             => $home . '#website',
        'url'             => $home,
        'name'            => get_bloginfo( 'name' ),
        'description'     => get_bloginfo( 'description' ) ?: bti_seo_brand()['description'],
        'publisher'       => [ '@id' => $home . '#organization' ],
        'inLanguage'      => get_bloginfo( 'language' ),
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => [
                '@type'       => 'EntryPoint',
                'urlTemplate' => $home . '?s={search_term_string}',
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];

    bti_seo_emit_jsonld( $data );
}
add_action( 'wp_head', 'bti_seo_jsonld_website', 31 );

// ── JSON-LD: BreadcrumbList on every non-home page ──────────────
// Builds a minimal Home → Current trail. Replace with deeper hierarchy
// once category/parent relationships matter (e.g., All Tours → tour).
function bti_seo_jsonld_breadcrumbs(): void {
    if ( is_front_page() ) return;

    $items = [
        [
            '@type'    => 'ListItem',
            'position' => 1,
            'name'     => __( 'Home', 'bti-travel' ),
            'item'     => home_url( '/' ),
        ],
    ];

    $pos     = 2;
    $current = null;

    if ( is_singular() ) {
        // For pages: walk the post ancestor chain so child pages get a real trail.
        if ( is_page() ) {
            $ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
            foreach ( $ancestors as $aid ) {
                $items[] = [
                    '@type'    => 'ListItem',
                    'position' => $pos++,
                    'name'     => get_the_title( $aid ),
                    'item'     => get_permalink( $aid ),
                ];
            }
        }
        $current = [
            'name' => get_the_title(),
            'url'  => get_permalink(),
        ];
    } elseif ( is_post_type_archive() ) {
        $current = [
            'name' => post_type_archive_title( '', false ),
            'url'  => get_post_type_archive_link( get_query_var( 'post_type' ) ?: 'tour' ) ?: '',
        ];
    } elseif ( is_category() || is_tax() ) {
        $current = [
            'name' => single_term_title( '', false ),
            'url'  => get_term_link( get_queried_object() ),
        ];
    } elseif ( is_search() ) {
        $current = [
            'name' => __( 'Search Results', 'bti-travel' ),
            'url'  => '',
        ];
    } elseif ( is_404() ) {
        $current = [
            'name' => __( 'Page Not Found', 'bti-travel' ),
            'url'  => '',
        ];
    } elseif ( is_archive() ) {
        $current = [
            'name' => wp_strip_all_tags( get_the_archive_title() ),
            'url'  => '',
        ];
    }

    if ( $current && $current['name'] ) {
        $entry = [
            '@type'    => 'ListItem',
            'position' => $pos,
            'name'     => $current['name'],
        ];
        // schema.org allows 'item' to be omitted on the trailing leaf — keep it
        // when we have a stable URL so the breadcrumb shows it as a link in SERP.
        if ( ! empty( $current['url'] ) && ! is_wp_error( $current['url'] ) ) {
            $entry['item'] = $current['url'];
        }
        $items[] = $entry;
    }

    if ( count( $items ) < 2 ) return;

    bti_seo_emit_jsonld( [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $items,
    ] );
}
add_action( 'wp_head', 'bti_seo_jsonld_breadcrumbs', 32 );

// ============================================================
// Enqueue Styles & Scripts
// ============================================================
function bti_travel_scripts() {
    $ver = wp_get_theme()->get( 'Version' );

    wp_enqueue_style( 'bti-style',  get_stylesheet_uri(), [], $ver );
    // Fonts are self-hosted via @font-face in src/scss/_fonts.scss (Inter + Trip Sans).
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

// ============================================================
// TEMP: Bokun inspectors (admin-only).
// Usage:
//   ?bti_debug_bokun=<activity_id>          → raw /activity.json/{id}
//   ?bti_debug_bokun_avail=<activity_id>    → raw upcoming-availabilities
//   ?bti_debug_bokun_label=<activity_id>    → computed availability label
// Remove once Availability Rules field mapping is confirmed.
// ============================================================
add_action( 'template_redirect', function () {
    if ( ! isset( $_GET['bti_debug_bokun_label'] ) ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $id = (int) $_GET['bti_debug_bokun_label'];
    if ( $id <= 0 ) {
        wp_die( 'bti_debug_bokun_label requires a numeric activity id.' );
    }

    $api = new BTI_Bokun_API();
    if ( ! $api->is_configured() ) {
        wp_die( 'Bokun API not configured.' );
    }

    BTI_Bokun_API::flush_cache();

    $detail   = $api->get_activity( $id, 'ISK', 'EN' );
    $external = (string) ( $detail['externalId'] ?? '' );
    $year_round = bti_year_round_external_ids();

    $avail = $api->get_upcoming_availability( $id, 2000, 'ISK', 'EN' );

    $slots       = is_array( $avail ) ? $avail : [];
    $timestamps  = [];
    $months_seen = [];
    foreach ( $slots as $slot ) {
        $ts = bti_bokun_slot_timestamp( $slot );
        if ( $ts > 0 ) {
            $timestamps[] = $ts;
            $months_seen[ (int) gmdate( 'n', $ts ) ] = true;
        }
    }
    sort( $timestamps );

    $summary = [
        'activity_id'        => $id,
        'external_id'        => $external,
        'matches_year_round' => in_array( $external, $year_round, true ),
        'rules_label'        => bti_parse_bokun_availability_rules( $detail ),
        'slot_count'         => count( $slots ),
        'timestamp_count'    => count( $timestamps ),
        'first_slot'         => $timestamps ? gmdate( 'Y-m-d', $timestamps[0] ) : null,
        'last_slot'          => $timestamps ? gmdate( 'Y-m-d', end( $timestamps ) ) : null,
        'months_seen'        => array_keys( $months_seen ),
        'span_days'          => $timestamps
            ? (int) floor( ( end( $timestamps ) - $timestamps[0] ) / DAY_IN_SECONDS )
            : 0,
        'range_label'        => bti_parse_bokun_availability_range( $avail ),
        'final_label'        => bti_resolve_tour_availability_label(
            [ 'id' => $id, 'raw' => $detail ], $api, 'ISK', 'EN'
        ),
    ];

    nocache_headers();
    header( 'Content-Type: application/json; charset=utf-8' );
    echo wp_json_encode( $summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
    exit;
} );


add_action( 'template_redirect', function () {
    $is_activity = isset( $_GET['bti_debug_bokun'] );
    $is_avail    = isset( $_GET['bti_debug_bokun_avail'] );
    if ( ! $is_activity && ! $is_avail ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $id = (int) ( $_GET['bti_debug_bokun'] ?? $_GET['bti_debug_bokun_avail'] ?? 0 );
    if ( $id <= 0 ) {
        wp_die( 'Debug inspector requires a numeric activity id.' );
    }

    $api = new BTI_Bokun_API();
    if ( ! $api->is_configured() ) {
        wp_die( 'Bokun API not configured.' );
    }

    if ( $is_avail ) {
        // Bust the transient cache so we see fresh slot data.
        BTI_Bokun_API::flush_cache();
        $payload = $api->get_upcoming_availability( $id, 2000, 'ISK', 'EN' );
    } else {
        $payload = $api->get_activity( $id, 'ISK', 'EN' );
    }

    nocache_headers();
    header( 'Content-Type: application/json; charset=utf-8' );
    echo wp_json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
    exit;
} );
