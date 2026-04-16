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
        int    $per_page = 12,
        string $currency = 'ISK',
        string $lang     = 'EN'
    ): ?array {

        $cache_key = "bti_bokun_acts_{$page}_{$per_page}_{$currency}_{$lang}";
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $qs     = http_build_query( compact( 'lang', 'currency' ) );
        $path   = "/activity.json/search?{$qs}";
        $body   = [];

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
                  ?? [];

        $price_amt = (float) ( $price_obj['amount'] ?? $price_obj['value'] ?? 0 );
        // Search API returns price as a direct scalar at the top level
        if ( $price_amt === 0.0 ) {
            $price_amt = (float) ( $a['price'] ?? 0 );
        }
        $currency  = $str( $price_obj['currency'] ?? $a['currency'] ?? 'ISK' );

        // ── Duration ───────────────────────────────────────────
        $duration_raw = $a['duration'] ?? $a['durationText'] ?? '';
        // Bokun may return duration as {hours:8,minutes:0} — flatten it
        if ( is_array( $duration_raw ) ) {
            $h = (int) ( $duration_raw['hours']   ?? $duration_raw['hour']   ?? 0 );
            $m = (int) ( $duration_raw['minutes'] ?? $duration_raw['minute'] ?? 0 );
            $duration = $h > 0 && $m > 0 ? "{$h}h {$m}m" : ( $h > 0 ? "{$h}h" : ( $m > 0 ? "{$m}m" : '' ) );
        } else {
            $duration = (string) $duration_raw;
        }

        // If duration is in minutes (integer), convert
        if ( is_numeric( $duration ) && (int) $duration > 0 ) {
            $mins     = (int) $duration;
            $duration = $mins >= 60
                ? sprintf( '%dh %dm', intdiv( $mins, 60 ), $mins % 60 )
                : "{$mins} min";
        }

        // ── Ratings ────────────────────────────────────────────
        // Search API uses reviewRating; single-activity API may use reviewScore
        $rating  = (float) ( $a['reviewScore'] ?? $a['reviewRating'] ?? $a['reviewsAvg'] ?? $a['rating'] ?? 0 );
        $reviews = (int)   ( $a['reviewCount'] ?? $a['reviewsCount'] ?? $a['reviews'] ?? 0 );

        // ── Badge / category ───────────────────────────────────
        $badge = '';
        if ( ! empty( $a['categories'] ) ) {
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
            'location'    => $location ?: 'Reykjavík',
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
