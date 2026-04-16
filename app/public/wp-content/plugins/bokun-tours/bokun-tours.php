<?php
/**
 * Plugin Name: Bokun Tours Sync
 * Description: Automatically syncs tour products from Bokun API and displays them with customizable shortcodes matching your website design.
 * Version: 1.0.0
 * Author: Back to Iceland Travel
 * Text Domain: bokun-tours
 */

if (!defined('ABSPATH')) exit;

// ─── Constants ───
define('BTI_BOKUN_VERSION', '1.0.0');
define('BTI_BOKUN_PATH', plugin_dir_path(__FILE__));
define('BTI_BOKUN_URL', plugin_dir_url(__FILE__));
define('BTI_BOKUN_API_BASE', 'https://api.bokun.io');

// ─── Activation: Create DB Table ───
register_activation_hook(__FILE__, 'bti_bokun_activate');
function bti_bokun_activate() {
    global $wpdb;
    $table = $wpdb->prefix . 'bokun_tours';
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        bokun_id VARCHAR(100) NOT NULL,
        title VARCHAR(500) NOT NULL,
        slug VARCHAR(500) NOT NULL,
        excerpt TEXT,
        description LONGTEXT,
        duration VARCHAR(100),
        duration_text VARCHAR(255),
        price_from DECIMAL(12,2) DEFAULT 0,
        price_currency VARCHAR(10) DEFAULT 'ISK',
        rating DECIMAL(3,2) DEFAULT 0,
        review_count INT DEFAULT 0,
        location_from VARCHAR(255),
        availability_text VARCHAR(255),
        season_text VARCHAR(255),
        category VARCHAR(255),
        tags TEXT,
        photo_url TEXT,
        photos TEXT,
        booking_url TEXT,
        bokun_widget_id VARCHAR(255),
        is_active TINYINT(1) DEFAULT 1,
        is_featured TINYINT(1) DEFAULT 0,
        sort_order INT DEFAULT 0,
        raw_data LONGTEXT,
        synced_at DATETIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY bokun_id (bokun_id),
        KEY category (category),
        KEY is_active (is_active)
    ) $charset;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    // Schedule cron for auto-sync
    if (!wp_next_scheduled('bti_bokun_sync_cron')) {
        wp_schedule_event(time(), 'bti_bokun_15min', 'bti_bokun_sync_cron');
    }

    update_option('bti_bokun_db_version', BTI_BOKUN_VERSION);
}

// ─── Deactivation ───
register_deactivation_hook(__FILE__, 'bti_bokun_deactivate');
function bti_bokun_deactivate() {
    wp_clear_scheduled_hook('bti_bokun_sync_cron');
}

// ─── Custom Cron Interval ───
add_filter('cron_schedules', 'bti_bokun_cron_interval');
function bti_bokun_cron_interval($schedules) {
    $interval = get_option('bti_bokun_sync_interval', 15);
    $schedules['bti_bokun_15min'] = array(
        'interval' => $interval * 60,
        'display'  => sprintf(__('Every %d minutes (Bokun Sync)', 'bokun-tours'), $interval),
    );
    return $schedules;
}

// ─── Cron Hook ───
add_action('bti_bokun_sync_cron', 'bti_bokun_do_sync');

// ═══════════════════════════════════════
// BOKUN API CLASS
// ═══════════════════════════════════════
class BTI_Bokun_API {

    private $access_key;
    private $secret_key;
    private $api_base;

    public function __construct() {
        $this->access_key = get_option('bti_bokun_access_key', '');
        $this->secret_key = get_option('bti_bokun_secret_key', '');
        $this->api_base   = get_option('bti_bokun_api_base', BTI_BOKUN_API_BASE);
    }

    /**
     * Generate HMAC authentication headers for Bokun API
     */
    private function get_auth_headers($method, $path) {
        $date = gmdate('Y-m-d H:i:s');
        $string_to_sign = $date . $this->access_key . strtoupper($method) . $path;
        $signature = base64_encode(hash_hmac('sha1', $string_to_sign, $this->secret_key, true));

        return array(
            'X-Bokun-Date'      => $date,
            'X-Bokun-AccessKey' => $this->access_key,
            'X-Bokun-Signature' => $signature,
            'Content-Type'      => 'application/json;charset=UTF-8',
        );
    }

    /**
     * Make authenticated API request
     */
    public function request($method, $path, $body = null) {
        $headers = $this->get_auth_headers($method, $path);
        $url = $this->api_base . $path;

        $args = array(
            'method'  => strtoupper($method),
            'headers' => $headers,
            'timeout' => 30,
        );

        if ($body !== null) {
            $args['body'] = json_encode($body);
        }

        $response = wp_remote_request($url, $args);

        if (is_wp_error($response)) {
            return array('error' => $response->get_error_message());
        }

        $code = wp_remote_retrieve_response_code($response);
        $data = json_decode(wp_remote_retrieve_body($response), true);

        if ($code >= 400) {
            return array('error' => "API returned HTTP $code", 'data' => $data);
        }

        return $data;
    }

    /**
     * Search/list all activities
     */
    public function get_all_activities($page = 1, $page_size = 100) {
        $lang = get_option('bti_bokun_language', 'EN');
        $currency = get_option('bti_bokun_currency', 'ISK');
        $path = "/activity.json/search?lang={$lang}&currency={$currency}";
        return $this->request('POST', $path, array(
            'page'     => $page,
            'pageSize' => $page_size,
        ));
    }

    /**
     * Get single activity details
     */
    public function get_activity($id) {
        $lang = get_option('bti_bokun_language', 'EN');
        $currency = get_option('bti_bokun_currency', 'ISK');
        $path = "/activity.json/{$id}?lang={$lang}&currency={$currency}";
        return $this->request('GET', $path);
    }

    /**
     * Test connection
     */
    public function test_connection() {
        return $this->get_all_activities(1, 1);
    }
}

// ═══════════════════════════════════════
// SYNC FUNCTION
// ═══════════════════════════════════════
function bti_bokun_do_sync() {
    global $wpdb;
    $table = $wpdb->prefix . 'bokun_tours';
    $api = new BTI_Bokun_API();

    $page = 1;
    $synced_ids = array();
    $has_more = true;

    while ($has_more) {
        $result = $api->get_all_activities($page, 100);

        if (isset($result['error'])) {
            update_option('bti_bokun_last_sync_error', $result['error']);
            update_option('bti_bokun_last_sync', current_time('mysql'));
            return false;
        }

        // Handle paginated results
        $items = array();
        if (isset($result['items'])) {
            $items = $result['items'];
            $has_more = count($items) >= 100;
        } elseif (isset($result['results'])) {
            $items = $result['results'];
            $has_more = count($items) >= 100;
        } elseif (is_array($result) && !isset($result['error'])) {
            $items = $result;
            $has_more = false;
        } else {
            $has_more = false;
        }

        foreach ($items as $activity) {
            $bokun_id = '';
            if (isset($activity['id'])) {
                $bokun_id = strval($activity['id']);
            }
            if (empty($bokun_id)) continue;

            $synced_ids[] = $bokun_id;

            // Extract data from API response
            $title = isset($activity['title']) ? $activity['title'] : '';
            $slug = sanitize_title($title);
            $excerpt = isset($activity['excerpt']) ? $activity['excerpt'] : (isset($activity['shortDescription']) ? $activity['shortDescription'] : '');
            $description = isset($activity['description']) ? $activity['description'] : '';

            // Duration
            $duration = '';
            $duration_text = '';
            if (isset($activity['durationInMinutes'])) {
                $mins = intval($activity['durationInMinutes']);
                $duration = $mins;
                if ($mins >= 60) {
                    $hours = floor($mins / 60);
                    $remaining = $mins % 60;
                    $duration_text = $remaining > 0 ? "{$hours}h {$remaining}min" : "{$hours} hours";
                } else {
                    $duration_text = "{$mins} min";
                }
            } elseif (isset($activity['duration'])) {
                $duration_text = $activity['duration'];
            }
            if (isset($activity['durationText'])) {
                $duration_text = $activity['durationText'];
            }

            // Price
            $price_from = 0;
            if (isset($activity['nextDefaultPriceAmount'])) {
                $price_from = floatval($activity['nextDefaultPriceAmount']);
            } elseif (isset($activity['fromPrice'])) {
                $price_from = floatval($activity['fromPrice']);
            } elseif (isset($activity['priceFrom'])) {
                $price_from = floatval($activity['priceFrom']);
            }

            $currency = isset($activity['nextDefaultPriceCurrency']) ? $activity['nextDefaultPriceCurrency'] : get_option('bti_bokun_currency', 'ISK');

            // Rating
            $rating = 0;
            $review_count = 0;
            if (isset($activity['reviewAverageRating'])) {
                $rating = floatval($activity['reviewAverageRating']);
            } elseif (isset($activity['rating'])) {
                $rating = floatval($activity['rating']);
            }
            if (isset($activity['reviewCount'])) {
                $review_count = intval($activity['reviewCount']);
            }

            // Location
            $location_from = '';
            if (isset($activity['meetingPlace'])) {
                $location_from = $activity['meetingPlace'];
            } elseif (isset($activity['location'])) {
                $location_from = is_array($activity['location']) ? (isset($activity['location']['address']) ? $activity['location']['address'] : '') : $activity['location'];
            }

            // Photos
            $photo_url = '';
            $photos = array();
            if (isset($activity['keyPhoto'])) {
                $kp = $activity['keyPhoto'];
                if (is_array($kp) && isset($kp['url'])) {
                    $photo_url = $kp['url'];
                } elseif (is_string($kp)) {
                    $photo_url = $kp;
                }
            }
            if (isset($activity['photos']) && is_array($activity['photos'])) {
                foreach ($activity['photos'] as $photo) {
                    if (is_array($photo) && isset($photo['url'])) {
                        $photos[] = $photo['url'];
                    } elseif (is_string($photo)) {
                        $photos[] = $photo;
                    }
                }
            }
            if (empty($photo_url) && !empty($photos)) {
                $photo_url = $photos[0];
            }

            // Category / Tags
            $category = '';
            $tags = array();
            if (isset($activity['categories']) && is_array($activity['categories'])) {
                foreach ($activity['categories'] as $cat) {
                    if (is_array($cat) && isset($cat['name'])) {
                        $tags[] = $cat['name'];
                    } elseif (is_string($cat)) {
                        $tags[] = $cat;
                    }
                }
                $category = !empty($tags) ? $tags[0] : '';
            }

            // Season / Availability
            $season_text = '';
            if (isset($activity['seasonText'])) {
                $season_text = $activity['seasonText'];
            }

            $availability_text = '';
            if (isset($activity['availabilityText'])) {
                $availability_text = $activity['availabilityText'];
            }

            // Booking URL
            $booking_url = '';
            $booking_channel_uuid = get_option('bti_bokun_booking_channel_uuid', '');
            if (!empty($booking_channel_uuid)) {
                $booking_url = "https://widgets.bokun.io/online-sales/{$booking_channel_uuid}/experience-calendar/{$bokun_id}";
            }

            // Upsert
            $existing = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE bokun_id = %s", $bokun_id));

            $data = array(
                'bokun_id'          => $bokun_id,
                'title'             => $title,
                'slug'              => $slug,
                'excerpt'           => $excerpt,
                'description'       => $description,
                'duration'          => $duration,
                'duration_text'     => $duration_text,
                'price_from'        => $price_from,
                'price_currency'    => $currency,
                'rating'            => $rating,
                'review_count'      => $review_count,
                'location_from'     => $location_from,
                'availability_text' => $availability_text,
                'season_text'       => $season_text,
                'category'          => $category,
                'tags'              => json_encode($tags),
                'photo_url'         => $photo_url,
                'photos'            => json_encode($photos),
                'booking_url'       => $booking_url,
                'is_active'         => 1,
                'raw_data'          => json_encode($activity),
                'synced_at'         => current_time('mysql'),
            );

            if ($existing) {
                $wpdb->update($table, $data, array('bokun_id' => $bokun_id));
            } else {
                $wpdb->insert($table, $data);
            }
        }

        $page++;
    }

    // Mark tours that are no longer in Bokun as inactive
    if (!empty($synced_ids)) {
        $placeholders = implode(',', array_fill(0, count($synced_ids), '%s'));
        $wpdb->query($wpdb->prepare(
            "UPDATE $table SET is_active = 0 WHERE bokun_id NOT IN ($placeholders)",
            ...$synced_ids
        ));
    }

    update_option('bti_bokun_last_sync', current_time('mysql'));
    update_option('bti_bokun_last_sync_error', '');
    update_option('bti_bokun_last_sync_count', count($synced_ids));

    return true;
}

// ═══════════════════════════════════════
// ADMIN SETTINGS PAGE
// ═══════════════════════════════════════
add_action('admin_menu', 'bti_bokun_admin_menu');
function bti_bokun_admin_menu() {
    add_menu_page(
        'Bokun Tours',
        'Bokun Tours',
        'manage_options',
        'bokun-tours',
        'bti_bokun_admin_page',
        'dashicons-airplane',
        30
    );
}

add_action('admin_init', 'bti_bokun_register_settings');
function bti_bokun_register_settings() {
    register_setting('bti_bokun_settings', 'bti_bokun_access_key');
    register_setting('bti_bokun_settings', 'bti_bokun_secret_key');
    register_setting('bti_bokun_settings', 'bti_bokun_api_base');
    register_setting('bti_bokun_settings', 'bti_bokun_booking_channel_uuid');
    register_setting('bti_bokun_settings', 'bti_bokun_language');
    register_setting('bti_bokun_settings', 'bti_bokun_currency');
    register_setting('bti_bokun_settings', 'bti_bokun_sync_interval');
}

// Handle manual sync
add_action('admin_init', 'bti_bokun_handle_manual_sync');
function bti_bokun_handle_manual_sync() {
    if (isset($_POST['bti_bokun_manual_sync']) && check_admin_referer('bti_bokun_sync_nonce')) {
        $result = bti_bokun_do_sync();
        if ($result) {
            add_settings_error('bti_bokun', 'sync_success', 'Tours synced successfully!', 'updated');
        } else {
            $error = get_option('bti_bokun_last_sync_error', 'Unknown error');
            add_settings_error('bti_bokun', 'sync_error', 'Sync failed: ' . esc_html($error), 'error');
        }
    }

    if (isset($_POST['bti_bokun_test_connection']) && check_admin_referer('bti_bokun_sync_nonce')) {
        $api = new BTI_Bokun_API();
        $result = $api->test_connection();
        if (isset($result['error'])) {
            add_settings_error('bti_bokun', 'test_error', 'Connection failed: ' . esc_html($result['error']), 'error');
        } else {
            add_settings_error('bti_bokun', 'test_success', 'Connection successful! API is responding.', 'updated');
        }
    }
}

function bti_bokun_admin_page() {
    global $wpdb;
    $table = $wpdb->prefix . 'bokun_tours';
    $tour_count = $wpdb->get_var("SELECT COUNT(*) FROM $table WHERE is_active = 1");
    $last_sync = get_option('bti_bokun_last_sync', 'Never');
    $last_error = get_option('bti_bokun_last_sync_error', '');
    ?>
    <div class="wrap">
        <h1>Bokun Tours Sync</h1>

        <?php settings_errors('bti_bokun'); ?>

        <div style="display:flex; gap:20px; margin-bottom:20px;">
            <div style="background:#fff; border:1px solid #ccd0d4; border-radius:4px; padding:20px; flex:1;">
                <h3 style="margin-top:0;">Sync Status</h3>
                <p><strong>Active Tours:</strong> <?php echo intval($tour_count); ?></p>
                <p><strong>Last Sync:</strong> <?php echo esc_html($last_sync); ?></p>
                <?php if ($last_error): ?>
                    <p style="color:red;"><strong>Last Error:</strong> <?php echo esc_html($last_error); ?></p>
                <?php endif; ?>
                <form method="post">
                    <?php wp_nonce_field('bti_bokun_sync_nonce'); ?>
                    <button type="submit" name="bti_bokun_manual_sync" class="button button-primary">Sync Now</button>
                    <button type="submit" name="bti_bokun_test_connection" class="button">Test Connection</button>
                </form>
            </div>
            <div style="background:#fff; border:1px solid #ccd0d4; border-radius:4px; padding:20px; flex:1;">
                <h3 style="margin-top:0;">Shortcodes</h3>
                <p>Use these shortcodes on any page:</p>
                <code>[bokun_tours]</code> — Show all tours<br><br>
                <code>[bokun_tours category="Private Tours"]</code><br><br>
                <code>[bokun_tours featured="yes" limit="4"]</code><br><br>
                <code>[bokun_tours category="Airport Transfer" columns="4"]</code><br><br>
                <code>[bokun_tour id="123"]</code> — Single tour card
            </div>
        </div>

        <form method="post" action="options.php">
            <?php settings_fields('bti_bokun_settings'); ?>

            <table class="form-table">
                <tr>
                    <th>API Access Key</th>
                    <td><input type="text" name="bti_bokun_access_key" value="<?php echo esc_attr(get_option('bti_bokun_access_key')); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th>API Secret Key</th>
                    <td><input type="password" name="bti_bokun_secret_key" value="<?php echo esc_attr(get_option('bti_bokun_secret_key')); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th>API Base URL</th>
                    <td><input type="url" name="bti_bokun_api_base" value="<?php echo esc_attr(get_option('bti_bokun_api_base', BTI_BOKUN_API_BASE)); ?>" class="regular-text" />
                    <p class="description">Default: https://api.bokun.io</p></td>
                </tr>
                <tr>
                    <th>Booking Channel UUID</th>
                    <td><input type="text" name="bti_bokun_booking_channel_uuid" value="<?php echo esc_attr(get_option('bti_bokun_booking_channel_uuid')); ?>" class="regular-text" />
                    <p class="description">Found in Bokun → Sales Tools → Booking Channels. Used for "Book Now" links.</p></td>
                </tr>
                <tr>
                    <th>Language</th>
                    <td>
                        <select name="bti_bokun_language">
                            <?php
                            $lang = get_option('bti_bokun_language', 'EN');
                            $langs = array('EN' => 'English', 'IS' => 'Icelandic', 'DE' => 'German', 'FR' => 'French', 'ES' => 'Spanish');
                            foreach ($langs as $code => $name) {
                                echo '<option value="' . esc_attr($code) . '"' . selected($lang, $code, false) . '>' . esc_html($name) . '</option>';
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Currency</th>
                    <td>
                        <select name="bti_bokun_currency">
                            <?php
                            $cur = get_option('bti_bokun_currency', 'ISK');
                            $currencies = array('ISK' => 'ISK - Icelandic Króna', 'EUR' => 'EUR - Euro', 'USD' => 'USD - US Dollar', 'GBP' => 'GBP - British Pound');
                            foreach ($currencies as $code => $name) {
                                echo '<option value="' . esc_attr($code) . '"' . selected($cur, $code, false) . '>' . esc_html($name) . '</option>';
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Auto-Sync Interval (minutes)</th>
                    <td><input type="number" name="bti_bokun_sync_interval" value="<?php echo esc_attr(get_option('bti_bokun_sync_interval', 15)); ?>" min="5" max="1440" />
                    <p class="description">How often to pull updates from Bokun (minimum 5 min).</p></td>
                </tr>
            </table>

            <?php submit_button('Save Settings'); ?>
        </form>

        <h2>Synced Tours</h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Last Synced</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $tours = $wpdb->get_results("SELECT * FROM $table ORDER BY sort_order ASC, title ASC LIMIT 50");
                if (empty($tours)) {
                    echo '<tr><td colspan="7">No tours synced yet. Configure your API keys and click "Sync Now".</td></tr>';
                }
                foreach ($tours as $tour) {
                    $photo = !empty($tour->photo_url) ? '<img src="' . esc_url($tour->photo_url) . '" style="width:60px;height:40px;object-fit:cover;border-radius:4px;" />' : '—';
                    $status = $tour->is_active ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>';
                    $price = $tour->price_currency . ' ' . number_format($tour->price_from, 0, '.', ',');
                    echo "<tr>
                        <td>{$photo}</td>
                        <td><strong>" . esc_html($tour->title) . "</strong><br><small>ID: {$tour->bokun_id}</small></td>
                        <td>" . esc_html($tour->category) . "</td>
                        <td>{$price}</td>
                        <td>" . esc_html($tour->rating) . "</td>
                        <td>{$status}</td>
                        <td>" . esc_html($tour->synced_at) . "</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <?php
}

// ═══════════════════════════════════════
// WEBHOOK ENDPOINT (for real-time sync)
// ═══════════════════════════════════════
add_action('rest_api_init', 'bti_bokun_register_webhook');
function bti_bokun_register_webhook() {
    register_rest_route('bokun-tours/v1', '/webhook', array(
        'methods'  => 'POST',
        'callback' => 'bti_bokun_handle_webhook',
        'permission_callback' => '__return_true',
    ));
}

function bti_bokun_handle_webhook($request) {
    $headers = $request->get_headers();
    $body = $request->get_json_params();
    $topic = isset($headers['x_bokun_topic']) ? $headers['x_bokun_topic'][0] : '';

    // Log the webhook
    error_log("Bokun Webhook: topic={$topic} body=" . json_encode($body));

    // Trigger a full sync on any product change
    if (in_array($topic, array('experiences/create', 'experiences/update', 'experiences/delete'))) {
        bti_bokun_do_sync();
    }

    return new WP_REST_Response(array('status' => 'ok'), 200);
}

// ═══════════════════════════════════════
// FRONTEND CSS
// ═══════════════════════════════════════
add_action('wp_enqueue_scripts', 'bti_bokun_enqueue_styles');
function bti_bokun_enqueue_styles() {
    wp_enqueue_style('bti-bokun-tours', BTI_BOKUN_URL . 'bokun-tours-style.css', array(), BTI_BOKUN_VERSION);
}

// ═══════════════════════════════════════
// SHORTCODES
// ═══════════════════════════════════════

// [bokun_tours] — Tour grid
add_shortcode('bokun_tours', 'bti_bokun_tours_shortcode');
function bti_bokun_tours_shortcode($atts) {
    global $wpdb;
    $table = $wpdb->prefix . 'bokun_tours';

    $atts = shortcode_atts(array(
        'category'  => '',
        'tag'       => '',
        'featured'  => '',
        'limit'     => 12,
        'columns'   => 4,
        'style'     => 'card',       // card, featured, minimal
        'orderby'   => 'sort_order',
        'order'     => 'ASC',
        'ids'       => '',           // comma-separated bokun IDs
        'show_badges'   => 'yes',
        'show_rating'   => 'yes',
        'show_price'    => 'yes',
        'show_duration' => 'yes',
        'show_season'   => 'yes',
        'show_location' => 'yes',
        'button_text'   => 'Book Now',
    ), $atts, 'bokun_tours');

    $where = array("is_active = 1");
    $params = array();

    if (!empty($atts['category'])) {
        $where[] = "category = %s";
        $params[] = $atts['category'];
    }

    if (!empty($atts['tag'])) {
        $where[] = "tags LIKE %s";
        $params[] = '%' . $wpdb->esc_like($atts['tag']) . '%';
    }

    if ($atts['featured'] === 'yes') {
        $where[] = "is_featured = 1";
    }

    if (!empty($atts['ids'])) {
        $ids = array_map('trim', explode(',', $atts['ids']));
        $placeholders = implode(',', array_fill(0, count($ids), '%s'));
        $where[] = "bokun_id IN ($placeholders)";
        $params = array_merge($params, $ids);
    }

    $where_sql = implode(' AND ', $where);
    $orderby = sanitize_sql_orderby($atts['orderby'] . ' ' . $atts['order']) ?: 'sort_order ASC';
    $limit = intval($atts['limit']);

    $query = "SELECT * FROM $table WHERE $where_sql ORDER BY $orderby LIMIT $limit";
    if (!empty($params)) {
        $query = $wpdb->prepare($query, ...$params);
    }

    $tours = $wpdb->get_results($query);

    if (empty($tours)) {
        return '<p class="bti-no-tours">No tours available at the moment.</p>';
    }

    $cols = intval($atts['columns']);
    $style = sanitize_html_class($atts['style']);

    ob_start();
    echo '<div class="bti-tours-grid bti-cols-' . $cols . ' bti-style-' . $style . '">';

    foreach ($tours as $tour) {
        echo bti_bokun_render_tour_card($tour, $atts);
    }

    echo '</div>';
    return ob_get_clean();
}

// [bokun_tour id="123"] — Single tour card
add_shortcode('bokun_tour', 'bti_bokun_single_tour_shortcode');
function bti_bokun_single_tour_shortcode($atts) {
    global $wpdb;
    $table = $wpdb->prefix . 'bokun_tours';

    $atts = shortcode_atts(array(
        'id'          => '',
        'style'       => 'featured',
        'button_text' => 'Book Now',
    ), $atts, 'bokun_tour');

    if (empty($atts['id'])) return '';

    $tour = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE bokun_id = %s AND is_active = 1", $atts['id']));
    if (!$tour) return '';

    return bti_bokun_render_tour_card($tour, $atts);
}

/**
 * Render a single tour card (matches your mockup design)
 */
function bti_bokun_render_tour_card($tour, $atts = array()) {
    $defaults = array(
        'style'         => 'card',
        'show_badges'   => 'yes',
        'show_rating'   => 'yes',
        'show_price'    => 'yes',
        'show_duration' => 'yes',
        'show_season'   => 'yes',
        'show_location' => 'yes',
        'button_text'   => 'Book Now',
    );
    $atts = wp_parse_args($atts, $defaults);

    $photo = !empty($tour->photo_url) ? esc_url($tour->photo_url) : '';
    $title = esc_html($tour->title);
    $price = esc_html($tour->price_currency) . '&nbsp;&nbsp;' . number_format($tour->price_from, 0, '.', ',');
    $rating = floatval($tour->rating);
    $booking_url = !empty($tour->booking_url) ? esc_url($tour->booking_url) : '#';
    $is_featured = $tour->is_featured ? ' bti-featured' : '';
    $btn_text = esc_html($atts['button_text']);

    // Star rating HTML
    $stars_html = '';
    if ($atts['show_rating'] === 'yes' && $rating > 0) {
        $stars_html = '<div class="bti-tour-rating">';
        $stars_html .= '<span class="bti-ta-icon">&#9899;</span> ';
        $stars_html .= '<span class="bti-rating-num">' . number_format($rating, 1) . '</span>';
        $stars_html .= '<span class="bti-stars">';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= floor($rating)) {
                $stars_html .= '<span class="bti-star bti-star-full">★</span>';
            } elseif ($i - $rating < 1) {
                $stars_html .= '<span class="bti-star bti-star-half">★</span>';
            } else {
                $stars_html .= '<span class="bti-star bti-star-empty">☆</span>';
            }
        }
        $stars_html .= '</span></div>';
    }

    $card = '<div class="bti-tour-card' . $is_featured . '">';

    // Photo with overlay title
    $card .= '<div class="bti-tour-photo">';
    if ($photo) {
        $card .= '<img src="' . $photo . '" alt="' . $title . '" loading="lazy" />';
    }
    // Featured badge
    if ($tour->is_featured && $atts['show_badges'] === 'yes') {
        $card .= '<span class="bti-badge bti-badge-featured">Featured Tour</span>';
    }
    // Tags/category badges
    $tags = json_decode($tour->tags, true);
    if ($atts['show_badges'] === 'yes' && !empty($tags) && is_array($tags)) {
        $card .= '<span class="bti-badge bti-badge-category">' . esc_html($tags[0]) . '</span>';
    }
    // Title overlay
    $card .= '<div class="bti-tour-title-overlay">';
    $card .= '<h3 class="bti-tour-title">' . $title . '</h3>';
    $card .= '</div>';
    $card .= '</div>';

    // Card body
    $card .= '<div class="bti-tour-body">';

    // Location
    if ($atts['show_location'] === 'yes' && !empty($tour->location_from)) {
        $card .= '<div class="bti-tour-location"><span class="bti-icon">📍</span> ' . esc_html($tour->location_from) . '</div>';
    }

    // Rating
    $card .= $stars_html;

    // Meta row: season + duration
    $card .= '<div class="bti-tour-meta">';
    if ($atts['show_season'] === 'yes' && !empty($tour->season_text)) {
        $card .= '<div class="bti-tour-season"><span class="bti-icon">📅</span> ' . esc_html($tour->season_text) . '</div>';
    } elseif ($atts['show_season'] === 'yes' && !empty($tour->availability_text)) {
        $card .= '<div class="bti-tour-season"><span class="bti-icon">📅</span> ' . esc_html($tour->availability_text) . '</div>';
    }
    if ($atts['show_duration'] === 'yes' && !empty($tour->duration_text)) {
        $card .= '<div class="bti-tour-duration"><span class="bti-icon">🕐</span> ' . esc_html($tour->duration_text) . '</div>';
    }
    $card .= '</div>';

    // Footer: Price + Book Now
    $card .= '<div class="bti-tour-footer">';
    if ($atts['show_price'] === 'yes') {
        $card .= '<div class="bti-tour-price"><span class="bti-price-icon">💰</span> ' . $price . '</div>';
    }
    $card .= '<a href="' . $booking_url . '" class="bti-book-btn" target="_blank" rel="noopener">' . $btn_text . ' →</a>';
    $card .= '</div>';

    $card .= '</div>'; // .bti-tour-body
    $card .= '</div>'; // .bti-tour-card

    return $card;
}

// ═══════════════════════════════════════
// FEATURED TOUR SHORTCODE (large hero card)
// ═══════════════════════════════════════
add_shortcode('bokun_featured_tour', 'bti_bokun_featured_tour_shortcode');
function bti_bokun_featured_tour_shortcode($atts) {
    global $wpdb;
    $table = $wpdb->prefix . 'bokun_tours';

    $atts = shortcode_atts(array(
        'id'          => '',
        'button_text' => 'Book Now',
    ), $atts, 'bokun_featured_tour');

    $tour = null;
    if (!empty($atts['id'])) {
        $tour = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE bokun_id = %s AND is_active = 1", $atts['id']));
    } else {
        $tour = $wpdb->get_row("SELECT * FROM $table WHERE is_featured = 1 AND is_active = 1 ORDER BY sort_order ASC LIMIT 1");
    }

    if (!$tour) return '';

    $photo = !empty($tour->photo_url) ? esc_url($tour->photo_url) : '';
    $title = esc_html($tour->title);
    $price = esc_html($tour->price_currency) . '&nbsp;&nbsp;' . number_format($tour->price_from, 0, '.', ',');
    $rating = floatval($tour->rating);
    $booking_url = !empty($tour->booking_url) ? esc_url($tour->booking_url) : '#';

    $html = '<div class="bti-featured-tour">';
    $html .= '<div class="bti-featured-photo" style="background-image:url(' . $photo . ')">';
    $html .= '<div class="bti-featured-overlay">';
    if ($tour->is_featured) {
        $html .= '<span class="bti-badge bti-badge-featured">Featured Tour</span>';
    }
    $html .= '<h3 class="bti-featured-title">' . $title . '</h3>';
    if (!empty($tour->location_from)) {
        $html .= '<div class="bti-featured-location">📍 ' . esc_html($tour->location_from) . '</div>';
    }
    if ($rating > 0) {
        $html .= '<div class="bti-featured-rating">';
        $html .= '<span>' . number_format($rating, 1) . '</span> ';
        for ($i = 1; $i <= 5; $i++) {
            $html .= $i <= round($rating) ? '★' : '☆';
        }
        $html .= '</div>';
    }
    $html .= '<div class="bti-featured-meta">';
    if (!empty($tour->season_text)) $html .= '<span>📅 ' . esc_html($tour->season_text) . '</span>';
    if (!empty($tour->duration_text)) $html .= '<span>🕐 ' . esc_html($tour->duration_text) . '</span>';
    $html .= '</div>';
    $html .= '<div class="bti-featured-footer">';
    $html .= '<div class="bti-featured-price">💰 ' . $price . '</div>';
    $html .= '<a href="' . $booking_url . '" class="bti-book-btn bti-book-btn-lg" target="_blank" rel="noopener">' . esc_html($atts['button_text']) . ' →</a>';
    $html .= '</div>';
    $html .= '</div>'; // overlay
    $html .= '</div>'; // photo
    $html .= '</div>'; // featured-tour

    return $html;
}
