<?php
/**
 * Section: Footer Gallery
 * Full-width image strip above the footer. Used on all Main Pages.
 *
 * ACF Fields (registered in inc/acf-fields.php):
 *   fg_images — Gallery (returns array of image arrays)
 */

$images = get_field( 'fg_images' );

if ( ! $images ) return;
?>
<section class="footer-gallery" aria-label="<?php esc_attr_e( 'Photo gallery', 'bti-travel' ); ?>">
    <div class="footer-gallery__strip">
        <?php foreach ( $images as $img ) : ?>
            <div class="footer-gallery__item">
                <img src="<?php echo esc_url( $img['url'] ); ?>"
                     alt="<?php echo esc_attr( $img['alt'] ?? '' ); ?>"
                     loading="lazy">
            </div>
        <?php endforeach; ?>
    </div>
</section>
