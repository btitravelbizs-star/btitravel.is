<?php
/**
 * BTI Travel – FileBird Gallery Helper
 *
 * Reads attachment IDs from FileBird (plugin: filebird) folder names.
 * Admins manage galleries via Media Library → FileBird folders.
 * No custom admin UI needed — FileBird handles it.
 *
 * Usage in templates:
 *   $ids = bti_get_filebird_gallery( 'Puffin Section' );
 *   foreach ( $ids as $id ) {
 *       echo wp_get_attachment_image( $id, 'bti-card' );
 *   }
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Return attachment IDs belonging to a FileBird folder by name.
 * Returns an empty array if FileBird is not active or the folder doesn't exist.
 *
 * @param  string $folder_name  Exact folder name as shown in the Media Library
 * @return int[]
 */
function bti_get_filebird_gallery( string $folder_name ): array {
    global $wpdb;

    // Bail early if FileBird tables don't exist
    $folder_table = $wpdb->prefix . 'fbv';
    $link_table   = $wpdb->prefix . 'fbv_attachment_folder';

    if ( $wpdb->get_var( "SHOW TABLES LIKE '$folder_table'" ) !== $folder_table ) {
        return [];
    }

    $folder_id = (int) $wpdb->get_var( $wpdb->prepare(
        "SELECT id FROM `$folder_table` WHERE name = %s LIMIT 1",
        $folder_name
    ) );

    if ( ! $folder_id ) return [];

    $ids = $wpdb->get_col( $wpdb->prepare(
        "SELECT attachment_id FROM `$link_table` WHERE folder_id = %d ORDER BY attachment_id ASC",
        $folder_id
    ) );

    return array_map( 'intval', $ids );
}
