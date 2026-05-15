<?php
/**
 * Section: Tripadvisor — Travelers' Choice Awards (About page)
 * Larger awards layout: badge, "Awards 2025" title, Visit Us pill, body + Top 10%.
 * Used exclusively by page-about.php. Hardcoded content, no admin fields.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$img_uri     = get_template_directory_uri() . '/images';
$profile_url = 'https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html';
?>
<section class="tripadvisor-awards p-4 p-xxl-5 js-reveal" aria-label="<?php esc_attr_e( 'Tripadvisor Travelers Choice Awards', 'bti-travel' ); ?>">
    <div class="tripadvisor-awards__inner p-0 mx-xxl-5 p-xxl-5">

        <!-- ── Award badge (centered) ─────────────────── -->
        <div class="tripadvisor-awards__badge">
            <img class="tripadvisor-awards__award-mark"
                src="<?php echo esc_url( "$img_uri/travellerchoice-620.svg" ); ?>"
                alt="<?php esc_attr_e( 'Tripadvisor Travelers\' Choice', 'bti-travel' ); ?>"
                loading="lazy">
        </div>

        <!-- ── Title row: title (left) + Visit Us pill (right) ── -->
        <div class="tripadvisor-awards__title-row">
            <h3 class="tripadvisor-awards__award-title">
                <?php esc_html_e( 'Tripadvisor', 'bti-travel' ); ?><br>
                <?php esc_html_e( 'Travelers&rsquo; Choice', 'bti-travel' ); ?><br>
                <?php esc_html_e( 'Awards 2025', 'bti-travel' ); ?>
            </h3>

            <a class="tripadvisor-awards__visit"
               href="<?php echo esc_url( $profile_url ); ?>"
               target="_blank" rel="noopener noreferrer">
                <span class="tripadvisor-awards__visit-label">
                    <?php esc_html_e( 'VISIT US', 'bti-travel' ); ?>
                </span>
                <svg class="tripadvisor-awards__visit-arrow" xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none" aria-hidden="true">
                    <path d="M1 1L5 5L1 9" stroke="#161B19" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <img src="<?php echo esc_url( "$img_uri/tripadvisor-wordmark.svg" ); ?>"
                     alt="Tripadvisor" class="tripadvisor-awards__visit-logo" loading="lazy">
            </a>
        </div>

        <!-- ── Divider ────────────────────────────────── -->
        <hr class="tripadvisor-awards__divider" aria-hidden="true">

        <!-- ── Body (left) + Top 10% (right) ──────────── -->
        <div class="tripadvisor-awards__content">
            <div class="tripadvisor-awards__body">
                <h2 class="tripadvisor-awards__heading">
                    <?php esc_html_e( 'Back to Iceland travel', 'bti-travel' ); ?>
                </h2>
                <p class="tripadvisor-awards__desc">
                    <?php esc_html_e(
                        'Reviewed by thousands of Tripadvisor travelers, ranks #40 out of 404 Outdoor Activities in Reykjavík, placing it in the top 10%',
                        'bti-travel'
                    ); ?>
                </p>
            </div>

            <div class="tripadvisor-awards__top">
                <span class="tripadvisor-awards__top-label"><?php esc_html_e( 'Top', 'bti-travel' ); ?></span>
                <span class="tripadvisor-awards__top-percent">10%</span>
            </div>
        </div>

    </div>
</section>
