<?php
/**
 * Section: Footer Gallery
 * Full-width photo carousel above the footer. Used on all Main Pages.
 *
 * Image source priority:
 *   1. FileBird folder mapped to the current page template (see $folder_map)
 *   2. ACF field "fg_images" (legacy fallback)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Map page template OR page slug → FileBird folder name (managed in Media Library)
$tpl_map = [
    'page-private-tours.php'            => 'Footer Gallery - Private Tour',
    'page-minibus-day-tours.php'        => 'Footer Gallery - Mini Bus Day Tour',
    'page-northern-lights.php'          => 'Footer Gallery - Northern Lights',
    'page-private-airport-transfer.php' => 'Footer Gallery - Private Airport Transfer',
];
$slug_map = [
    'private-tours'            => 'Footer Gallery - Private Tour',
    'minibus-day-tours'        => 'Footer Gallery - Mini Bus Day Tour',
    'northern-lights'          => 'Footer Gallery - Northern Lights',
    'private-airport-transfer' => 'Footer Gallery - Private Airport Transfer',
];

$slides = [];

// Try FileBird folder first (works whether the template is assigned in admin or resolved via filename)
if ( is_page() && function_exists( 'bti_get_filebird_gallery' ) ) {
    $tpl    = get_page_template_slug( get_the_ID() );
    $slug   = get_post_field( 'post_name', get_the_ID() );
    $folder = $tpl_map[ $tpl ] ?? $slug_map[ $slug ] ?? '';

    if ( $folder ) {
        $ids = bti_get_filebird_gallery( $folder );
        foreach ( $ids as $id ) {
            $full = wp_get_attachment_image_url( $id, 'full' );
            if ( ! $full ) continue;
            $slides[] = [
                'src'   => $full,
                'thumb' => wp_get_attachment_image_url( $id, 'bti-card' ) ?: $full,
                'alt'   => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: get_the_title( $id ),
            ];
        }
    }
}

// Fall back to ACF gallery field
if ( empty( $slides ) ) {
    $images = get_field( 'fg_images' );
    if ( is_array( $images ) ) {
        foreach ( $images as $img ) {
            if ( empty( $img['url'] ) ) continue;
            $slides[] = [
                'src'   => $img['sizes']['large'] ?? $img['url'],
                'thumb' => $img['sizes']['medium'] ?? $img['url'],
                'alt'   => $img['alt'] ?? '',
            ];
        }
    }
}

if ( empty( $slides ) ) return;

$total = count( $slides );
?>
<section class="footer-gallery" aria-label="<?php esc_attr_e( 'Photo gallery', 'bti-travel' ); ?>">
    <div class="footer-gallery__carousel swiper" data-gallery="footer">
        <div class="swiper-wrapper">
            <?php foreach ( $slides as $i => $s ) : ?>
                <div class="swiper-slide footer-gallery__slide">
                    <button type="button"
                            class="footer-gallery__item"
                            data-lightbox="footer"
                            data-index="<?php echo (int) $i; ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'Open image %1$d of %2$d in gallery', 'bti-travel' ), $i + 1, $total ) ); ?>">
                        <img src="<?php echo esc_url( $s['thumb'] ); ?>"
                             alt="<?php echo esc_attr( $s['alt'] ); ?>"
                             loading="lazy" />
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ── Lightbox modal ─────────────────────────────────── -->
    <div id="footer-lightbox" class="fg-lightbox" aria-hidden="true" role="dialog" aria-modal="true"
         aria-label="<?php esc_attr_e( 'Photo Gallery', 'bti-travel' ); ?>">

        <button class="fg-lightbox__close" aria-label="<?php esc_attr_e( 'Close gallery', 'bti-travel' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708z"/>
            </svg>
        </button>

        <div class="fg-lightbox__body">
            <button class="fg-lightbox__nav fg-lightbox__prev" aria-label="<?php esc_attr_e( 'Previous image', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                </svg>
            </button>

            <div class="fg-lightbox__stage">
                <img src="" alt="" class="fg-lightbox__img" />
                <div class="fg-lightbox__counter"></div>
            </div>

            <button class="fg-lightbox__nav fg-lightbox__next" aria-label="<?php esc_attr_e( 'Next image', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </button>
        </div>

        <div class="fg-lightbox__thumbs-wrap">
            <div class="fg-lightbox__thumbs">
                <?php foreach ( $slides as $i => $lbimg ) : ?>
                    <button class="fg-lightbox__thumb" data-index="<?php echo (int) $i; ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'View image %1$d of %2$d', 'bti-travel' ), $i + 1, $total ) ); ?>">
                        <img src="<?php echo esc_url( $lbimg['thumb'] ); ?>" alt="" loading="lazy" />
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="fg-lightbox__backdrop" id="footer-lightbox-backdrop" aria-hidden="true"></div>

    <script>window.footerGalleryImages=<?php echo wp_json_encode( array_values( $slides ) ); ?>;</script>
</section>
