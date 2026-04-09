<?php
/**
 * Section: Tripadvisor
 * Social proof / review badge. Used on all Main Pages.
 *
 * ACF Fields (registered in inc/acf-fields.php):
 *   ta_heading       — Text   (default: "Our guests love us")
 *   ta_rating        — Number (e.g. 5.0)
 *   ta_review_count  — Number (e.g. 1200)
 *   ta_profile_url   — URL    (link to TripAdvisor profile)
 */

$heading      = get_field( 'ta_heading' )      ?: __( 'Our guests love us', 'bti-travel' );
$rating       = get_field( 'ta_rating' )       ?: '5.0';
$review_count = get_field( 'ta_review_count' ) ?: '';
$profile_url  = get_field( 'ta_profile_url' )  ?: '#';

$img_uri = get_template_directory_uri() . '/images';
?>
<section class="tripadvisor-section js-reveal">
    <div class="tripadvisor-section__inner">
        <h2 class="tripadvisor-section__heading"><?php echo esc_html( $heading ); ?></h2>
        <div class="tripadvisor-section__badge">
            <img src="<?php echo esc_url( "$img_uri/travellerchoice-620.svg" ); ?>"
                 alt="TripAdvisor Travelers' Choice"
                 width="80" height="65" loading="lazy">
            <div class="tripadvisor-section__info">
                <span class="tripadvisor-section__rating"><?php echo esc_html( $rating ); ?></span>
                <?php if ( $review_count ) : ?>
                    <span class="tripadvisor-section__count">
                        <?php printf(
                            esc_html__( 'Based on %s reviews', 'bti-travel' ),
                            number_format( (int) $review_count )
                        ); ?>
                    </span>
                <?php endif; ?>
                <a href="<?php echo esc_url( $profile_url ); ?>"
                   class="tripadvisor-section__link"
                   target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e( 'Read reviews on TripAdvisor', 'bti-travel' ); ?>
                </a>
            </div>
        </div>
    </div>
</section>
