<?php
/**
 * Admin bar "Clear Cache" button.
 * Flushes the WordPress object cache (and transients) on click.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'admin_bar_menu', function ( $wp_admin_bar ) {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $url = wp_nonce_url(
        add_query_arg( 'bti_clear_cache', '1', admin_url() ),
        'bti_clear_cache'
    );

    $wp_admin_bar->add_node( [
        'id'    => 'bti-clear-cache',
        'title' => '⟳ Clear Cache',
        'href'  => $url,
        'meta'  => [ 'title' => 'Flush WordPress object cache & transients' ],
    ] );
}, 100 );

add_action( 'admin_init', function () {
    if ( empty( $_GET['bti_clear_cache'] ) ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    check_admin_referer( 'bti_clear_cache' );

    wp_cache_flush();

    // Delete all transients from the options table (covers non-persistent cache setups).
    global $wpdb;
    $wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_%' OR option_name LIKE '\\_site\\_transient\\_%'" );

    wp_safe_redirect( add_query_arg( 'bti_cache_cleared', '1', admin_url() ) );
    exit;
} );

add_action( 'admin_notices', function () {
    if ( empty( $_GET['bti_cache_cleared'] ) ) {
        return;
    }
    echo '<div class="notice notice-success is-dismissible"><p>Cache cleared.</p></div>';
} );
