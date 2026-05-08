<?php
/**
 * Bokun Settings Page — Settings → Bokun
 * Stores API credentials and provides a connection test + cache flush.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================================
// Register admin menu + settings
// ============================================================
add_action( 'admin_menu', function () {
    add_options_page(
        __( 'Bokun Settings', 'bti-travel' ),
        __( 'Bokun',          'bti-travel' ),
        'manage_options',
        'bti-bokun-settings',
        'bti_bokun_settings_page'
    );
} );

add_action( 'admin_init', function () {
    register_setting( 'bti_bokun_group', 'bti_bokun_access_key',   [ 'sanitize_callback' => 'sanitize_text_field' ] );
    register_setting( 'bti_bokun_group', 'bti_bokun_secret_key',   [ 'sanitize_callback' => 'sanitize_text_field' ] );
    register_setting( 'bti_bokun_group', 'bti_bokun_channel_uuid', [ 'sanitize_callback' => 'sanitize_text_field' ] );
    register_setting( 'bti_bokun_group', 'bti_bokun_vendor_id',    [ 'sanitize_callback' => 'absint' ] );

    // Product List ID mappings — each drives a specific page/section on the site.
    foreach ( bti_bokun_list_option_map() as $option => $label ) {
        register_setting( 'bti_bokun_group', $option, [ 'sanitize_callback' => 'absint' ] );
    }
} );

/**
 * Central registry mapping WP option keys to Bokun Product Lists.
 * Adding a new list here auto-creates a settings field and a getter.
 */
function bti_bokun_list_option_map(): array {
    return [
        'bti_bokun_list_private_tours'                 => 'Private Tours — main grid',
        'bti_bokun_list_private_tours_featured'        => 'Private Tours — featured banner',
        'bti_bokun_list_private_tours_bestsellers'     => 'Private Tours — bestsellers (homepage)',
        'bti_bokun_list_minibus'                       => 'Mini Bus Day Tours — main grid',
        'bti_bokun_list_minibus_bestsellers'           => 'Mini Bus Day Tours — bestsellers (homepage)',
        'bti_bokun_list_northern_lights'               => 'Northern Lights Tours — main grid',
        'bti_bokun_list_airport_transfer'              => 'Private Airport Transfer — main grid',
        'bti_bokun_list_airport_transfer_bestsellers'  => 'Private Airport Transfer — bestsellers (homepage)',
    ];
}

// ============================================================
// AJAX: Raw API debug — shows exactly what Bokun returns
// ============================================================
add_action( 'wp_ajax_bti_bokun_debug', function () {
    check_ajax_referer( 'bti_bokun_test_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

    $api = new BTI_Bokun_API();

    // 1. active-ids
    $ids = $api->get_active_ids();

    // 2. raw search response (bypass cache)
    BTI_Bokun_API::flush_cache();
    $search = $api->get_activities( 1, 3 );

    // 3. single activity — use first active id if available
    $first_id     = is_array( $ids ) ? ( $ids[0] ?? null ) : null;
    $single       = $first_id ? $api->get_activity( (int) $first_id ) : null;
    $single_keys  = $single ? array_keys( $single ) : null;

    wp_send_json_success( [
        'active_ids'         => $ids,
        'active_ids_count'   => is_array( $ids ) ? count( $ids ) : 0,
        'search_keys'        => is_array( $search ) ? array_keys( $search ) : null,
        'search_first_item'  => is_array( $search ) ? ( $search['items'][0] ?? $search['results'][0] ?? $search[0] ?? 'NOT FOUND' ) : $search,
        'single_id_tested'   => $first_id,
        'single_keys'        => $single_keys,
        'single_desc_fields' => $single ? array_filter( [
            'description'      => substr( (string) ( $single['description']      ?? '' ), 0, 120 ),
            'shortDescription' => substr( (string) ( $single['shortDescription'] ?? '' ), 0, 120 ),
            'excerpt'          => substr( (string) ( $single['excerpt']          ?? '' ), 0, 120 ),
            'body'             => substr( (string) ( $single['body']             ?? '' ), 0, 120 ),
            'fullDescription'  => substr( (string) ( $single['fullDescription']  ?? '' ), 0, 120 ),
        ] ) : null,
    ] );
} );

// ============================================================
// Handle cache flush action
// ============================================================
add_action( 'admin_post_bti_bokun_flush_cache', function () {
    check_admin_referer( 'bti_bokun_flush_cache' );
    BTI_Bokun_API::flush_cache();
    wp_redirect( add_query_arg( [
        'page'    => 'bti-bokun-settings',
        'flushed' => '1',
    ], admin_url( 'options-general.php' ) ) );
    exit;
} );

// ============================================================
// Handle connection test (AJAX)
// ============================================================
add_action( 'wp_ajax_bti_bokun_test', function () {
    check_ajax_referer( 'bti_bokun_test_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( [ 'message' => 'Insufficient permissions.' ] );
    }
    $api = new BTI_Bokun_API();
    if ( $api->is_configured() && $api->test_connection() ) {
        wp_send_json_success( [ 'message' => '✓ Connected successfully.' ] );
    } else {
        wp_send_json_error( [ 'message' => '✗ Connection failed. Check your credentials.' ] );
    }
} );

// ============================================================
// Settings page HTML
// ============================================================
function bti_bokun_settings_page(): void {
    $access_key   = esc_attr( get_option( 'bti_bokun_access_key',   '' ) );
    $channel_uuid = esc_attr( get_option( 'bti_bokun_channel_uuid', '' ) );
    $vendor_id    = (int) get_option( 'bti_bokun_vendor_id', 0 );
    $has_secret   = get_option( 'bti_bokun_secret_key', '' ) !== '';
    $flushed      = isset( $_GET['flushed'] );

    // Inline styles keep it self-contained (no extra stylesheet needed)
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Bokun API Settings', 'bti-travel' ); ?></h1>

        <?php if ( $flushed ) : ?>
            <div class="notice notice-success is-dismissible">
                <p><?php esc_html_e( 'Bokun cache cleared.', 'bti-travel' ); ?></p>
            </div>
        <?php endif; ?>

        <div style="display:grid; grid-template-columns:1fr 340px; gap:2rem; margin-top:1.5rem; max-width:1000px;">

            <!-- Left: credentials form -->
            <div>
                <form method="post" action="options.php">
                    <?php settings_fields( 'bti_bokun_group' ); ?>

                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">
                                <label for="bti_bokun_access_key">
                                    <?php esc_html_e( 'Access Key', 'bti-travel' ); ?>
                                </label>
                            </th>
                            <td>
                                <input
                                    type="text"
                                    id="bti_bokun_access_key"
                                    name="bti_bokun_access_key"
                                    value="<?php echo $access_key; ?>"
                                    class="regular-text"
                                    placeholder="e.g. de235a6a15c340b6b1e1cb5f3687d04a"
                                >
                                <p class="description">
                                    <?php esc_html_e( 'Found in Bokun admin → Settings → Connections → API Keys', 'bti-travel' ); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="bti_bokun_secret_key">
                                    <?php esc_html_e( 'Secret Key', 'bti-travel' ); ?>
                                </label>
                            </th>
                            <td>
                                <input
                                    type="password"
                                    id="bti_bokun_secret_key"
                                    name="bti_bokun_secret_key"
                                    value=""
                                    class="regular-text"
                                    placeholder="<?php echo $has_secret ? esc_attr__( '(saved — leave blank to keep)', 'bti-travel' ) : ''; ?>"
                                    autocomplete="new-password"
                                >
                                <?php if ( $has_secret ) : ?>
                                    <p class="description" style="color:#2271b1;">
                                        <?php esc_html_e( '✓ Secret key is saved. Leave blank to keep the existing value.', 'bti-travel' ); ?>
                                    </p>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="bti_bokun_channel_uuid">
                                    <?php esc_html_e( 'Booking Channel UUID', 'bti-travel' ); ?>
                                </label>
                            </th>
                            <td>
                                <input
                                    type="text"
                                    id="bti_bokun_channel_uuid"
                                    name="bti_bokun_channel_uuid"
                                    value="<?php echo $channel_uuid; ?>"
                                    class="regular-text"
                                    placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx"
                                >
                                <p class="description">
                                    <?php esc_html_e( 'Required for search requests. Found in Bokun admin → Sales → Booking Channels.', 'bti-travel' ); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="bti_bokun_vendor_id">
                                    <?php esc_html_e( 'Your Vendor / Supplier ID', 'bti-travel' ); ?>
                                </label>
                            </th>
                            <td>
                                <input
                                    type="number"
                                    id="bti_bokun_vendor_id"
                                    name="bti_bokun_vendor_id"
                                    value="<?php echo $vendor_id ?: ''; ?>"
                                    class="small-text"
                                    placeholder="e.g. 346"
                                    min="1"
                                >
                                <p class="description">
                                    <?php esc_html_e( 'Your Bokun supplier/vendor ID. Found in Bokun admin → Settings → Company information (numeric ID in URL). Legacy — Product Lists below are the new mechanism.', 'bti-travel' ); ?>
                                </p>
                            </td>
                        </tr>
                    </table>

                    <h2 style="margin-top:2rem;"><?php esc_html_e( 'Product List IDs', 'bti-travel' ); ?></h2>
                    <p class="description" style="margin-bottom:1rem;">
                        <?php esc_html_e( 'Map each site section to a Bokun Product List. Find list IDs in Bokun admin → Settings → Product Lists (the number after the # symbol).', 'bti-travel' ); ?>
                    </p>
                    <table class="form-table" role="presentation">
                        <?php foreach ( bti_bokun_list_option_map() as $option => $label ) :
                            $value = (int) get_option( $option, 0 );
                        ?>
                            <tr>
                                <th scope="row">
                                    <label for="<?php echo esc_attr( $option ); ?>">
                                        <?php echo esc_html( $label ); ?>
                                    </label>
                                </th>
                                <td>
                                    <input
                                        type="number"
                                        id="<?php echo esc_attr( $option ); ?>"
                                        name="<?php echo esc_attr( $option ); ?>"
                                        value="<?php echo $value ?: ''; ?>"
                                        class="small-text"
                                        placeholder="e.g. 107354"
                                        min="1"
                                    >
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                    <?php submit_button( __( 'Save Settings', 'bti-travel' ) ); ?>
                </form>

                <!-- Test connection -->
                <hr style="margin:1.5rem 0;">
                <h2 style="font-size:1rem; margin-bottom:.75rem;">
                    <?php esc_html_e( 'Test Connection', 'bti-travel' ); ?>
                </h2>
                <button id="bti-bokun-test" class="button button-secondary">
                    <?php esc_html_e( 'Test API Connection', 'bti-travel' ); ?>
                </button>
                <span id="bti-bokun-test-result" style="margin-left:1rem; font-weight:600;"></span>

                <!-- Debug raw response -->
                <hr style="margin:1.5rem 0;">
                <h2 style="font-size:1rem; margin-bottom:.75rem;">
                    <?php esc_html_e( 'Debug API Response', 'bti-travel' ); ?>
                </h2>
                <p class="description" style="margin-bottom:.75rem;">
                    <?php esc_html_e( 'See the raw data Bokun returns to diagnose display issues.', 'bti-travel' ); ?>
                </p>
                <button id="bti-bokun-debug" class="button button-secondary">
                    <?php esc_html_e( 'Fetch Raw Response', 'bti-travel' ); ?>
                </button>
                <pre id="bti-bokun-debug-output"
                     style="margin-top:1rem; background:#1d2327; color:#a7aaad; padding:1rem;
                            border-radius:4px; font-size:0.72rem; line-height:1.6;
                            max-height:320px; overflow:auto; display:none; white-space:pre-wrap;">
                </pre>

                <!-- Flush cache -->
                <hr style="margin:1.5rem 0;">
                <h2 style="font-size:1rem; margin-bottom:.75rem;">
                    <?php esc_html_e( 'Cache', 'bti-travel' ); ?>
                </h2>
                <p class="description" style="margin-bottom:.75rem;">
                    <?php esc_html_e( 'Tour data is cached for 1 hour. Click below to force a refresh immediately.', 'bti-travel' ); ?>
                </p>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <?php wp_nonce_field( 'bti_bokun_flush_cache' ); ?>
                    <input type="hidden" name="action" value="bti_bokun_flush_cache">
                    <button type="submit" class="button button-secondary">
                        <?php esc_html_e( 'Clear Bokun Cache', 'bti-travel' ); ?>
                    </button>
                </form>
            </div>

            <!-- Right: how-to card -->
            <div style="background:#f0f6fc; border:1px solid #c3d9f0; border-radius:6px; padding:1.25rem 1.5rem;">
                <h3 style="margin-top:0; font-size:0.9rem; color:#1d2327;">
                    <?php esc_html_e( 'How to get your API keys', 'bti-travel' ); ?>
                </h3>
                <ol style="font-size:0.82rem; line-height:1.7; padding-left:1.25rem; color:#50575e;">
                    <li><?php esc_html_e( 'Log in to your Bokun account.', 'bti-travel' ); ?></li>
                    <li><?php esc_html_e( 'Go to Settings → Connections → API Keys.', 'bti-travel' ); ?></li>
                    <li><?php esc_html_e( 'Click "Create API Key" and copy the Access Key and Secret Key.', 'bti-travel' ); ?></li>
                    <li><?php esc_html_e( 'For the Channel UUID, go to Sales → Booking Channels and copy the UUID of your channel.', 'bti-travel' ); ?></li>
                </ol>
                <hr style="border:none; border-top:1px solid #c3d9f0; margin:1rem 0;">
                <p style="font-size:0.78rem; color:#50575e; margin:0;">
                    <?php esc_html_e( 'Base URL:', 'bti-travel' ); ?>
                    <code>https://api.bokun.io</code>
                </p>
                <p style="font-size:0.78rem; color:#50575e; margin:.5rem 0 0;">
                    <?php esc_html_e( 'Auth: HMAC-SHA1 (handled automatically)', 'bti-travel' ); ?>
                </p>
                <p style="font-size:0.78rem; color:#50575e; margin:.5rem 0 0;">
                    <?php esc_html_e( 'Note: Bokun charges a 1.5% fee on API bookings.', 'bti-travel' ); ?>
                </p>
            </div>

        </div><!-- /grid -->
    </div><!-- /wrap -->

    <script>
    (function () {
        const nonce = '<?php echo esc_js( wp_create_nonce( 'bti_bokun_test_nonce' ) ); ?>';

        // ── Test connection ──────────────────────────────────────
        const testBtn    = document.getElementById('bti-bokun-test');
        const testResult = document.getElementById('bti-bokun-test-result');
        if (testBtn) {
            testBtn.addEventListener('click', function () {
                testBtn.disabled       = true;
                testBtn.textContent    = '<?php echo esc_js( __( 'Testing…', 'bti-travel' ) ); ?>';
                testResult.textContent = '';

                fetch(ajaxurl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ action: 'bti_bokun_test', nonce }),
                })
                .then(r => r.json())
                .then(data => {
                    testResult.textContent = data.data?.message ?? (data.success ? '✓ OK' : '✗ Failed');
                    testResult.style.color = data.success ? '#00a32a' : '#d63638';
                })
                .catch(() => {
                    testResult.textContent = '✗ Request error';
                    testResult.style.color = '#d63638';
                })
                .finally(() => {
                    testBtn.disabled    = false;
                    testBtn.textContent = '<?php echo esc_js( __( 'Test API Connection', 'bti-travel' ) ); ?>';
                });
            });
        }

        // ── Debug raw response ───────────────────────────────────
        const debugBtn    = document.getElementById('bti-bokun-debug');
        const debugOutput = document.getElementById('bti-bokun-debug-output');
        if (debugBtn && debugOutput) {
            debugBtn.addEventListener('click', function () {
                debugBtn.disabled         = true;
                debugBtn.textContent      = '<?php echo esc_js( __( 'Fetching…', 'bti-travel' ) ); ?>';
                debugOutput.style.display = 'none';

                fetch(ajaxurl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ action: 'bti_bokun_debug', nonce }),
                })
                .then(r => r.json())
                .then(data => {
                    debugOutput.textContent   = JSON.stringify(data.data ?? data, null, 2);
                    debugOutput.style.display = 'block';
                })
                .catch(err => {
                    debugOutput.textContent   = 'Error: ' + err.message;
                    debugOutput.style.display = 'block';
                })
                .finally(() => {
                    debugBtn.disabled    = false;
                    debugBtn.textContent = '<?php echo esc_js( __( 'Fetch Raw Response', 'bti-travel' ) ); ?>';
                });
            });
        }
    })();
    </script>
    <?php
}

// ============================================================
// Preserve secret key when left blank on save
// ============================================================
add_filter( 'pre_update_option_bti_bokun_secret_key', function ( $new_value, $old_value ) {
    return trim( $new_value ) === '' ? $old_value : $new_value;
}, 10, 2 );
