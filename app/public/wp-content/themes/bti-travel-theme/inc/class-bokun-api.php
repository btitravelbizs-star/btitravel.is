<?php
/**
 * Bokun API — HMAC-SHA1 authenticated client with transient caching.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class BTI_Bokun_API {

    const BASE_URL  = 'https://api.bokun.io';
    const CACHE_TTL = HOUR_IN_SECONDS;
    const TIMEOUT   = 20;

    private string $access_key;
    private string $secret_key;
    private string $channel_uuid;

    public function __construct() {
        $this->access_key   = (string) get_option( 'bti_bokun_access_key',   '' );
        $this->secret_key   = (string) get_option( 'bti_bokun_secret_key',   '' );
        $this->channel_uuid = (string) get_option( 'bti_bokun_channel_uuid', '' );
    }

    // ================================================================
    // Public API methods
    // ================================================================

    public function is_configured(): bool {
        return $this->access_key !== '' && $this->secret_key !== '';
    }

    /**
     * Search / list activities. Tries POST search first, falls back to active-ids.
     */
    public function get_activities(
        int    $page     = 1,
        int    $per_page = 20,
        string $currency = 'ISK',
        string $lang     = 'EN'
    ): ?array {

        $cache_key = "bti_bokun_acts_{$page}_{$per_page}_{$currency}_{$lang}";
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $qs   = http_build_query( compact( 'lang', 'currency' ) );
        $path = "/activity.json/search?{$qs}";
        $body = [
            'page'     => $page - 1, // Bokun uses 0-based page index
            'pageSize' => $per_page,
        ];

        if ( $this->channel_uuid ) {
            $body['bookingChannelUUID'] = $this->channel_uuid;
        }

        $result = $this->request( 'POST', $path, $body );

        if ( is_array( $result ) ) {
            set_transient( $cache_key, $result, self::CACHE_TTL );
        }

        return $result;
    }

    /**
     * Fetch ALL activities across all pages from Bokun.
     * Used when an operator filter is active and we need every product.
     */
    public function get_all_activities(
        string $currency = 'ISK',
        string $lang     = 'EN',
        int    $page_size = 50
    ): array {

        $cache_key = "bti_bokun_all_acts_{$currency}_{$lang}";
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $all  = [];
        $page = 1;

        do {
            $response = $this->get_activities( $page, $page_size, $currency, $lang );
            $items    = self::extract_items( $response );

            if ( empty( $items ) ) break;

            $all = array_merge( $all, $items );

            // Stop if Bokun returned fewer items than the page size — last page reached.
            $done = count( $items ) < $page_size;
            $page++;

            // Safety cap: never exceed 10 pages (500 products).
            if ( $page > 10 ) break;

        } while ( ! $done );

        set_transient( $cache_key, $all, self::CACHE_TTL );

        return $all;
    }

    /**
     * Fetch a single Bokun Product List by ID.
     * Used to drive curated per-page/per-section product groupings that are
     * managed in Bokun admin → Settings → Product Lists.
     *
     * @param int    $id        Product List ID (the number after # in Bokun admin).
     * @param string $currency  ISO currency code.
     * @param string $lang      Language code.
     * @return array|null
     */
    public function get_product_list(
        int    $id,
        string $currency = 'ISK',
        string $lang     = 'EN'
    ): ?array {

        $cache_key = "bti_bokun_list_{$id}_{$currency}_{$lang}";
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $qs     = http_build_query( compact( 'lang', 'currency' ) );
        $path   = "/product-list.json/{$id}?{$qs}";
        $result = $this->request( 'GET', $path );

        if ( is_array( $result ) ) {
            set_transient( $cache_key, $result, self::CACHE_TTL );
        }

        return $result;
    }

    /**
     * Fetch all activities owned by the authenticated vendor (your own Experiences).
     * active-ids returns {suppliers:[{supplierId, activityIds:[...]}]} — we flatten
     * all IDs across every supplier, then fetch each activity individually.
     *
     * NOTE: prefer get_all_activities() for bulk display — it uses the channel search
     * which fetches 50 at a time instead of one call per product.
     *
     * @param string $currency  ISO currency code.
     * @param string $lang      Language code.
     * @return array[]
     */
    public function get_own_activities(
        string $currency = 'ISK',
        string $lang     = 'EN'
    ): array {

        $cache_key = "bti_bokun_own_acts_{$currency}_{$lang}";
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        // active-ids response: { suppliers: [ { supplierId, activityIds: [...] } ] }
        $response = $this->get_active_ids();
        $flat_ids = [];

        if ( isset( $response['suppliers'] ) && is_array( $response['suppliers'] ) ) {
            foreach ( $response['suppliers'] as $supplier ) {
                foreach ( (array) ( $supplier['activityIds'] ?? [] ) as $id ) {
                    $flat_ids[] = (int) $id;
                }
            }
        } elseif ( is_array( $response ) && isset( $response[0] ) && is_int( $response[0] ) ) {
            // Flat array fallback in case Bokun changes the response shape.
            $flat_ids = array_map( 'intval', $response );
        }

        if ( empty( $flat_ids ) ) return [];

        $activities = [];
        foreach ( $flat_ids as $id ) {
            $activity = $this->get_activity( $id, $currency, $lang );
            if ( is_array( $activity ) ) {
                $activities[] = $activity;
            }
        }

        set_transient( $cache_key, $activities, self::CACHE_TTL );

        return $activities;
    }

    /**
     * Fetch a single activity by ID.
     */
    public function get_activity(
        int    $id,
        string $currency = 'ISK',
        string $lang     = 'EN'
    ): ?array {

        $cache_key = "bti_bokun_act_{$id}_{$currency}_{$lang}";
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $qs     = http_build_query( compact( 'lang', 'currency' ) );
        $path   = "/activity.json/{$id}?{$qs}";
        $result = $this->request( 'GET', $path );

        if ( is_array( $result ) ) {
            set_transient( $cache_key, $result, self::CACHE_TTL );
        }

        return $result;
    }

    /**
     * Get all active (bookable) activity IDs.
     */
    public function get_active_ids(): ?array {
        $cache_key = 'bti_bokun_active_ids';
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $result = $this->request( 'GET', '/activity.json/active-ids' );

        if ( is_array( $result ) ) {
            set_transient( $cache_key, $result, self::CACHE_TTL );
        }

        return $result;
    }

    /**
     * Get the next N upcoming availabilities for an activity.
     *
     * @param int    $id       Activity ID.
     * @param int    $max      How many upcoming slots to return (1 = next only).
     * @param string $currency Currency code.
     * @param string $lang     Language code.
     * @return array|null
     */
    public function get_upcoming_availability(
        int    $id,
        int    $max      = 1,
        string $currency = 'ISK',
        string $lang     = 'EN'
    ): ?array {

        $cache_key = "bti_bokun_avail_{$id}_{$max}_{$currency}";
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $qs     = http_build_query( compact( 'lang', 'currency' ) );
        $path   = "/activity.json/{$id}/upcoming-availabilities/{$max}?{$qs}";
        $result = $this->request( 'GET', $path );

        // Cache availability shorter — 15 minutes
        if ( is_array( $result ) ) {
            set_transient( $cache_key, $result, 15 * MINUTE_IN_SECONDS );
        }

        return $result;
    }

    /**
     * Quick connectivity test.
     */
    public function test_connection(): bool {
        $result = $this->request( 'GET', '/activity.json/active-ids' );
        return is_array( $result );
    }

    /**
     * Purge all Bokun transients.
     */
    public static function flush_cache(): void {
        global $wpdb;
        $wpdb->query(
            "DELETE FROM {$wpdb->options}
             WHERE option_name LIKE '_transient_bti_bokun_%'
                OR option_name LIKE '_transient_timeout_bti_bokun_%'"
        );
    }

    // ================================================================
    // Extract items from any Bokun response shape
    // ================================================================

    /**
     * Bokun returns items under different keys depending on the endpoint.
     * This tries all known key names and falls back to the root array.
     *
     * Known wrappers: activityList, items, results, activities, data
     */
    public static function extract_items( ?array $response ): array {
        if ( ! is_array( $response ) ) return [];

        foreach ( [ 'activityList', 'items', 'results', 'activities', 'data' ] as $key ) {
            if ( isset( $response[ $key ] ) && is_array( $response[ $key ] ) ) {
                return $response[ $key ];
            }
        }

        // If the root itself is a list of objects (numeric keys with 'id')
        if ( isset( $response[0]['id'] ) ) {
            return $response;
        }

        return [];
    }

    // ================================================================
    // Normalise raw activity → display-ready array
    // ================================================================

    /**
     * Map all known Bokun field name variants to a consistent display array.
     *
     * @param array $a Raw activity from API.
     * @return array
     */
    public static function normalise_activity( array $a ): array {

        // Helper: safely flatten any multilingual / nested array to a plain string.
        // Bokun sometimes returns text fields as ['EN'=>'Hello','IS'=>'Halló'] or
        // duration as ['hours'=>8,'minutes'=>0] etc.
        $str = static function( $val, string $lang = 'EN' ): string {
            if ( is_array( $val ) ) {
                return (string) (
                    $val[ $lang ]
                    ?? $val[ strtolower( $lang ) ]
                    ?? $val['value']
                    ?? $val['text']
                    ?? $val['name']
                    ?? $val['title']
                    ?? ( reset( $val ) ?: '' )
                );
            }
            return (string) $val;
        };

        // ── Photo ──────────────────────────────────────────────
        // Search API uses keyPhoto; single-activity API uses primaryPhoto
        $photo     = $a['primaryPhoto'] ?? $a['keyPhoto'] ?? [];
        $image_url = $photo['largeUrl']
                  ?? $photo['originalUrl']
                  ?? $photo['thumbnailUrl']
                  ?? '';

        // Search API stores resized variants in a derived[] array
        if ( ! $image_url && ! empty( $photo['derived'] ) ) {
            foreach ( $photo['derived'] as $d ) {
                if ( ( $d['name'] ?? '' ) === 'large' ) {
                    $image_url = $d['url'] ?? $d['cleanUrl'] ?? '';
                    break;
                }
            }
            if ( ! $image_url ) {
                $image_url = $photo['derived'][0]['url'] ?? $photo['derived'][0]['cleanUrl'] ?? '';
            }
        }

        // Fall back to photos[] array
        if ( ! $image_url && ! empty( $a['photos'] ) ) {
            $first     = $a['photos'][0] ?? [];
            $image_url = $first['largeUrl'] ?? $first['thumbnailUrl'] ?? '';
            if ( ! $image_url && ! empty( $first['derived'] ) ) {
                foreach ( $first['derived'] as $d ) {
                    if ( ( $d['name'] ?? '' ) === 'large' ) { $image_url = $d['url'] ?? ''; break; }
                }
            }
        }

        // ── Price ──────────────────────────────────────────────
        // Bokun uses different keys across endpoints
        $price_obj = $a['lowestPrice']
                  ?? $a['fromPrice']
                  ?? $a['pricing']['defaultPrice']
                  ?? $a['defaultPrice']
                  ?? $a['nextDefaultPriceMoney']
                  ?? [];

        $price_amt = (float) ( $price_obj['amount'] ?? $price_obj['value'] ?? 0 );
        // Product-list / single-activity endpoint uses scalar nextDefaultPrice
        if ( $price_amt === 0.0 ) {
            $price_amt = (float) ( $a['nextDefaultPrice'] ?? 0 );
        }
        // Search API returns price as a direct scalar at the top level
        if ( $price_amt === 0.0 ) {
            $price_amt = (float) ( $a['price'] ?? 0 );
        }
        $currency  = $str(
            $price_obj['currency']
            ?? $a['currency']
            ?? ( $a['vendor']['currencyCode'] ?? '' )
            ?? 'ISK'
        );

        // ── Duration ───────────────────────────────────────────
        // Bokun returns duration in several shapes — normalize to a single,
        // human-readable string like "2 hours 30 minutes" or "8 hours".
        // Prefer `durationText` since it is the authoritative pre-formatted
        // string Bokun's own widgets render (matches the product page).
        $duration      = '';
        $h             = 0;
        $m             = 0;
        $duration_text = is_string( $a['durationText'] ?? null ) ? trim( $a['durationText'] ) : '';
        $duration_raw  = $a['duration'] ?? '';

        if ( $duration_text !== '' ) {
            if ( preg_match( '/(\d+)\s*h/i', $duration_text, $mh ) ) {
                $h = (int) $mh[1];
            }
            if ( preg_match( '/(\d+)\s*m(?:in)?/i', $duration_text, $mm ) ) {
                $m = (int) $mm[1];
            }
            // No numeric parts → keep original (e.g. "Full day", "Half day").
            if ( $h === 0 && $m === 0 ) {
                $duration = $duration_text;
            }
        } elseif ( is_array( $duration_raw ) ) {
            $h = (int) ( $duration_raw['hours']   ?? $duration_raw['hour']   ?? 0 );
            $m = (int) ( $duration_raw['minutes'] ?? $duration_raw['minute'] ?? 0 );
        } elseif ( is_numeric( $duration_raw ) ) {
            // Bokun's numeric `duration` is in minutes.
            $mins = (int) $duration_raw;
            $h    = intdiv( $mins, 60 );
            $m    = $mins % 60;
        } elseif ( is_string( $duration_raw ) && $duration_raw !== '' ) {
            if ( preg_match( '/(\d+)\s*h/i', $duration_raw, $mh ) ) {
                $h = (int) $mh[1];
            }
            if ( preg_match( '/(\d+)\s*m(?:in)?/i', $duration_raw, $mm ) ) {
                $m = (int) $mm[1];
            }
            if ( $h === 0 && $m === 0 ) {
                $duration = trim( $duration_raw );
            }
        }

        if ( $duration === '' && ( $h > 0 || $m > 0 ) ) {
            $parts = [];
            if ( $h > 0 ) {
                $parts[] = sprintf( _n( '%d hour', '%d hours', $h, 'bti-travel' ), $h );
            }
            if ( $m > 0 ) {
                $parts[] = sprintf( _n( '%d minute', '%d minutes', $m, 'bti-travel' ), $m );
            }
            $duration = implode( ' ', $parts );
        }

        // ── Ratings ────────────────────────────────────────────
        // Search API uses reviewRating; single-activity API may use reviewScore
        $rating  = (float) ( $a['reviewScore'] ?? $a['reviewRating'] ?? $a['reviewsAvg'] ?? $a['rating'] ?? 0 );
        $reviews = (int)   ( $a['reviewCount'] ?? $a['reviewsCount'] ?? $a['reviews'] ?? 0 );

        // ── Keywords ───────────────────────────────────────────
        // Bokun "Keywords" (admin UI) land in the `keywords` array on activity endpoints.
        $keywords = [];
        if ( ! empty( $a['keywords'] ) && is_array( $a['keywords'] ) ) {
            foreach ( $a['keywords'] as $kw ) {
                $kw_str = is_array( $kw )
                    ? $str( $kw['name'] ?? $kw['title'] ?? $kw['value'] ?? '' )
                    : (string) $kw;
                $kw_str = trim( $kw_str );
                if ( $kw_str !== '' ) {
                    $keywords[] = $kw_str;
                }
            }
            $keywords = array_values( array_unique( $keywords ) );
        }

        // ── Badge / category ───────────────────────────────────
        // Prefer first keyword; fall back to categories / activityCategories / productCategory.
        $badge = $keywords[0] ?? '';
        if ( ! $badge && ! empty( $a['categories'] ) ) {
            $badge = $str( $a['categories'][0]['name'] ?? $a['categories'][0] ?? '' );
        }
        // Search API returns activityCategories as uppercase enum strings e.g. "WHALE_WATCHING"
        if ( ! $badge && ! empty( $a['activityCategories'] ) ) {
            $raw_cat = $str( $a['activityCategories'][0] ?? '' );
            if ( $raw_cat ) {
                $badge = ucwords( strtolower( str_replace( '_', ' ', $raw_cat ) ) );
            }
        }
        if ( ! $badge ) {
            $badge = $str( $a['productCategory'] ?? $a['activityType'] ?? $a['type'] ?? 'Tour' );
        }

        // ── Booking URL ────────────────────────────────────────
        $booking_url = $str( $a['externalBookingUrl'] ?? $a['bookingUrl'] ?? $a['url'] ?? '' );

        // ── Location / departure city ───────────────────────────
        $location = '';
        if ( ! empty( $a['departurePoint'] ) ) {
            $dp       = $a['departurePoint'];
            $location = is_string( $dp ) ? $dp : $str( $dp['title'] ?? $dp['name'] ?? $dp['address'] ?? $dp );
        }
        // Search API: locationCode.name (e.g. "Reykjavík") or googlePlace.city
        if ( ! $location && ! empty( $a['locationCode']['name'] ) ) {
            $location = $str( $a['locationCode']['name'] );
        }
        if ( ! $location && ! empty( $a['googlePlace']['city'] ) ) {
            $location = $str( $a['googlePlace']['city'] );
        }
        if ( ! $location && ! empty( $a['vendor']['city'] ) ) {
            $location = $str( $a['vendor']['city'] );
        }
        if ( ! $location ) {
            $location = $str( $a['startLocation'] ?? $a['city'] ?? $a['meetingPoint'] ?? '' );
        }
        $location = wp_strip_all_tags( $location );
        // If a full address is returned, keep only the first segment (city)
        if ( str_contains( $location, ',' ) ) {
            $location = trim( explode( ',', $location )[0] );
        }

        // ── Status ────────────────────────────────────────────
        // Bokun uses different fields across endpoints:
        //   status (string): "ACTIVE" | "INACTIVE" | "DRAFT"
        //   active / bookable / enabled (boolean)
        $status_str = strtoupper( (string) ( $a['status'] ?? '' ) );
        if ( $status_str !== '' ) {
            $is_active = $status_str === 'ACTIVE';
        } else {
            // Fall back to boolean flags when no status string is present.
            $is_active = (bool) ( $a['active'] ?? $a['bookable'] ?? $a['enabled'] ?? true );
        }

        return [
            'id'          => (int)    ( $a['id']               ?? 0 ),
            'title'       => $str( $a['title']            ?? '' ),
            'slug'        => $str( $a['slug']             ?? '' ),
            'description' => wp_strip_all_tags( $str( $a['excerpt'] ?? $a['shortDescription'] ?? $a['description'] ?? '' ) ),
            'duration'    => $duration,
            'price'       => $price_amt > 0
                                 ? number_format( $price_amt, 0, '.', ',' )
                                 : '',
            'currency'    => $currency,
            'rating'      => $rating,
            'reviews'     => $reviews,
            'image_url'   => $image_url,
            'booking_url' => $booking_url,
            'badge'       => $badge,
            'keywords'    => $keywords,
            'location'    => $location ?: 'Reykjavík',
            'active'      => $is_active,
            // Raw data kept for custom access
            'raw'         => $a,
        ];
    }

    // ================================================================
    // Internal — HTTP + HMAC-SHA1 signing
    // ================================================================

    private function sign( string $method, string $path ): array {
        // Strip query string from path for signing (Bokun signs full path incl. QS)
        $date  = gmdate( 'Y-m-d H:i:s' );
        $input = $date . $this->access_key . strtoupper( $method ) . $path;
        $sig   = base64_encode( hash_hmac( 'sha1', $input, $this->secret_key, true ) );

        return [
            'X-Bokun-Date'      => $date,
            'X-Bokun-AccessKey' => $this->access_key,
            'X-Bokun-Signature' => $sig,
        ];
    }

    private function request( string $method, string $path, ?array $body = null ): ?array {
        if ( ! $this->is_configured() ) return null;

        $url     = self::BASE_URL . $path;
        $headers = array_merge(
            $this->sign( $method, $path ),
            [ 'Content-Type' => 'application/json', 'Accept' => 'application/json' ]
        );

        $args = [
            'method'  => strtoupper( $method ),
            'headers' => $headers,
            'timeout' => self::TIMEOUT,
        ];

        if ( $body !== null ) {
            $args['body'] = wp_json_encode( $body );
        }

        $response = wp_remote_request( $url, $args );

        if ( is_wp_error( $response ) ) {
            error_log( '[BTI Bokun] WP_Error: ' . $response->get_error_message() );
            return null;
        }

        $code = (int) wp_remote_retrieve_response_code( $response );
        $raw  = wp_remote_retrieve_body( $response );

        if ( $code !== 200 ) {
            error_log( "[BTI Bokun] HTTP {$code} — {$method} {$path} — {$raw}" );
            return null;
        }

        $decoded = json_decode( $raw, true );
        return is_array( $decoded ) ? $decoded : null;
    }
}
