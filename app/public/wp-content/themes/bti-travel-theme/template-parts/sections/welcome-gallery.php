<?php
/**
 * Section: Welcome Gallery
 * Carousel of photos shown in the body of the Tailor-Made Tours page.
 * Mirrors footer-gallery's marquee carousel + lightbox, but uses its own
 * data-gallery key ("welcome") so both galleries can coexist on a page.
 *
 * Image source: FileBird folder "Tailor-Made Tours Gallery"
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$folder = $args['folder'] ?? 'Tailor-Made Tours Gallery';

$slides = [];
if ( function_exists( 'bti_get_filebird_gallery' ) ) {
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

if ( empty( $slides ) ) return;

$total = count( $slides );
?>
<section class="welcome-gallery footer-gallery py-xxl-5" aria-label="<?php esc_attr_e( 'Photo gallery', 'bti-travel' ); ?>">
    <div class="footer-gallery__carousel swiper" data-gallery="welcome">
        <div class="swiper-wrapper">
            <?php foreach ( $slides as $i => $s ) : ?>
                <div class="swiper-slide footer-gallery__slide">
                    <button type="button"
                            class="footer-gallery__item"
                            data-lightbox="welcome"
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
    <div id="welcome-lightbox" class="fg-lightbox" aria-hidden="true" role="dialog" aria-modal="true"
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
                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1 -.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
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
    <div class="fg-lightbox__backdrop" id="welcome-lightbox-backdrop" aria-hidden="true"></div>

    <script>window.welcomeGalleryImages=<?php echo wp_json_encode( array_values( $slides ) ); ?>;</script>
</section>
