<?php
/**
 * Section: Tripadvisor
 * Compact Travelers' Choice Awards banner shown above the Footer Gallery on
 * all main pages (except About — which uses its own tripadvisor-awards
 * template-part). Single-row layout: badge + title + Visit Us | body | Top 10%.
 * Hardcoded content, no admin fields.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$img_uri     = get_template_directory_uri() . '/images';
$profile_url = 'https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html';
?>
<section class="tripadvisor-section p-xxl-5 js-reveal" aria-label="<?php esc_attr_e( 'Tripadvisor Travelers Choice Awards', 'bti-travel' ); ?>">
    <div class="tripadvisor-section__inner p-4 p-xxl-5">

        <!-- ── Left: badge + title + visit pill ─────────── -->
        <div class="tripadvisor-section__award mb-4 mb-xxl-0">
            <img class="tripadvisor-section__award-mark"
                 src="<?php echo esc_url( "$img_uri/travellerchoice-620.svg" ); ?>"
                 alt="<?php esc_attr_e( 'Tripadvisor Travelers\' Choice', 'bti-travel' ); ?>"
                 loading="lazy">

            <div class="tripadvisor-section__award-text">
                <h3 class="tripadvisor-section__award-title">
                    <?php esc_html_e( 'Tripadvisor', 'bti-travel' ); ?><br>
                    <?php esc_html_e( 'Travelers&rsquo; Choice', 'bti-travel' ); ?><br>
                    <?php esc_html_e( 'Awards 2025', 'bti-travel' ); ?>
                </h3>

                <a class="tripadvisor-section__visit"
                   href="<?php echo esc_url( $profile_url ); ?>"
                   target="_blank" rel="noopener noreferrer">
                    <span class="tripadvisor-section__visit-label">
                        <?php esc_html_e( 'VISIT US', 'bti-travel' ); ?>
                    </span>
                    <svg class="tripadvisor-section__visit-arrow" xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none" aria-hidden="true">
                        <path d="M1 1L5 5L1 9" stroke="#161B19" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <img src="<?php echo esc_url( "$img_uri/tripadvisor-wordmark.svg" ); ?>"
                         alt="Tripadvisor" class="tripadvisor-section__visit-logo" loading="lazy">
                </a>
            </div>
        </div>

        <!-- ── Right: body + Top 10% callout ────────────── -->
        <div class="tripadvisor-section__content">
            <div class="tripadvisor-section__body">
                <h2 class="tripadvisor-section__heading">
                    <?php esc_html_e( 'Back to Iceland travel', 'bti-travel' ); ?>
                </h2>
                <p class="tripadvisor-section__desc">
                    <?php esc_html_e(
                        'Reviewed by thousands of Tripadvisor travelers, ranks #40 out of 404 Outdoor Activities in Reykjavík, placing it in the top 10%',
                        'bti-travel'
                    ); ?>
                </p>
            </div>

            <div class="tripadvisor-section__top">
                <span class="tripadvisor-section__top-label"><?php esc_html_e( 'Top', 'bti-travel' ); ?></span>
                <span class="tripadvisor-section__top-percent">10%</span>
            </div>
        </div>

    </div>
</section>
