<?php
/**
 * Template Part: Page Intro Section
 *
 * Two-column layout: heading + body text + optional CTA on the left,
 * media card (image + optional partner logos) on the right.
 *
 * ACF fields used: intro_eyebrow, intro_heading, intro_body,
 *                  intro_image, intro_cta_label, intro_cta_url,
 *                  intro_partner_label, intro_partner_logos
 */

$images_uri     = get_template_directory_uri() . '/images';

$eyebrow        = get_field( 'intro_eyebrow' );
$heading        = get_field( 'intro_heading' );
$subheading     = get_field( 'intro_subheading' );
$body           = get_field( 'intro_body' );
$image          = get_field( 'intro_image' );
$cta_label      = get_field( 'intro_cta_label' );
$cta_url        = get_field( 'intro_cta_url' );

$image_url = $image['url']        ?? '';
$image_alt = $image['alt']        ?? ( $heading ?: '' );
$card_title = get_field( 'intro_card_title' ) ?: ( $heading ?: '' );

if ( ! $heading && ! $body ) return;
?>

<section class="page-intro section-pad p-3 p-xxl-5">
    <div class="container-fluid p-0 p-xxl-5">
        <div class="page-intro__inner">

            <?php /* ── Left column: text ── */ ?>
            <div class="page-intro__text">
                <?php if ( $eyebrow ) : ?>
                    <span class="page-intro__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
                <?php endif; ?>

                <?php if ( $heading ) : ?>
                    <h2 class="page-intro__heading my-3 pb-3"><?php echo esc_html( $heading ); ?></h2>
                <?php endif; ?>

                <?php if ( $subheading ) : ?>
                    <h3 class="page-intro__subheading"><?php echo esc_html( $subheading ); ?></h3>
                <?php endif; ?>

                <?php
                // Mini Bus Day Tours: show the trusted-partner block as the
                // last item inside .page-intro__body so it collapses/expands
                // together with the body via the mobile Read More toggle.
                $bti_tpl       = is_page() ? get_page_template_slug( get_the_ID() ) : '';
                $bti_slug      = is_page() ? get_post_field( 'post_name', get_the_ID() ) : '';
                $bti_is_minibus = ( $bti_tpl === 'page-minibus-day-tours.php' || $bti_slug === 'minibus-day-tours' );
                ?>
                <?php if ( $body ) : ?>
                    <?php $body_id = 'page-intro-body-' . uniqid(); ?>
                    <div id="<?php echo esc_attr( $body_id ); ?>" class="page-intro__body<?php echo $bti_is_minibus ? ' page-intro__body--has-partners' : ''; ?>">
                        <?php echo wp_kses_post( $body ); ?>

                        <?php if ( $bti_is_minibus ) : ?>
                            <div class="page-intro__partners">
                                <div class="page-intro__partners-badge">
                                    <img src="<?php echo esc_url( bti_webp_url( $images_uri . '/operated-trusted-partners.png' ) ); ?>"
                                         alt="<?php esc_attr_e( 'Operated by our trusted local partner', 'bti-travel' ); ?>"
                                         width="96" height="96" loading="lazy" decoding="async">
                                    <span class="page-intro__partners-label">
                                        <?php esc_html_e( 'OPERATED BY OUR', 'bti-travel' ); ?><br>
                                        <?php esc_html_e( 'TRUSTED LOCAL PARTNER', 'bti-travel' ); ?>
                                    </span>
                                </div>
                                <div class="page-intro__partners-logos">
                                    <img src="<?php echo esc_url( $images_uri . '/eastwest-logo.svg' ); ?>"
                                         alt="East West" loading="lazy">
                                    <img src="<?php echo esc_url( $images_uri . '/troll-is-logo.svg' ); ?>"
                                         alt="Troll.is" loading="lazy">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button"
                            class="page-intro__toggle"
                            aria-controls="<?php echo esc_attr( $body_id ); ?>"
                            aria-expanded="false"
                            data-more-label="<?php esc_attr_e( 'Read More', 'bti-travel' ); ?>"
                            data-less-label="<?php esc_attr_e( 'Read Less', 'bti-travel' ); ?>">
                        <span class="page-intro__toggle-label"><?php esc_html_e( 'Read More', 'bti-travel' ); ?></span>
                        <i class="bi bi-chevron-down page-intro__toggle-icon" aria-hidden="true"></i>
                    </button>
                <?php endif; ?>

                <!-- <?php if ( $cta_label && $cta_url ) : ?>
                    <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn-primary page-intro__cta">
                        <?php echo esc_html( $cta_label ); ?>
                    </a>
                <?php endif; ?> -->
            </div>

            <?php /* ── Right column: media card ── */ ?>
            <?php if ( $image_url ) : ?>
                <div class="page-intro__media"
                     style="background-image:url('<?php echo esc_url( $image_url ); ?>');"
                     role="img"
                     aria-label="<?php echo esc_attr( $image_alt ); ?>">
                    

                    <div class="page-intro__ta">
                        <img class="page-intro__ta-logo"
                             src="<?php echo esc_url( $images_uri . '/travellerchoice-white-mini-2.svg' ); ?>"
                             alt="<?php esc_attr_e( "Tripadvisor Travelers' Choice", 'bti-travel' ); ?>"
                             width="40" height="40" loading="lazy">
                        <div class="page-intro__ta-text">
                            <span class="page-intro__ta-title"><?php esc_html_e( "Tripadvisor Travelers' Choice Awards", 'bti-travel' ); ?></span>
                            <span class="page-intro__ta-sub"><?php esc_html_e( 'Best of the best in Iceland: 2016 - 2025', 'bti-travel' ); ?></span>
                            <span class="page-intro__ta-rating">
                                <strong>4.9</strong>
                                <span class="page-intro__ta-stars" aria-hidden="true">
                                    <?php for ( $i = 0; $i < 4; $i++ ) : ?>
                                        <img src="<?php echo esc_url( $images_uri . '/bi-star-fill.svg' ); ?>" alt="" width="16" height="16" loading="lazy">
                                    <?php endfor; ?>
                                    <img src="<?php echo esc_url( $images_uri . '/bi-star-half.svg' ); ?>" alt="" width="16" height="16" loading="lazy">
                                </span>
                            </span>
                        </div>
                    </div>

                    <?php if ( $card_title || ( $cta_label && $cta_url ) ) : ?>
                        <div class="page-intro__media-footer">
                            <?php if ( $card_title ) : ?>
                                <h3 class="page-intro__card-title"><?php echo esc_html( $card_title ); ?></h3>
                            <?php endif; ?>
                            <?php if ( $cta_label && $cta_url ) : ?>
                                <a href="<?php echo esc_url( $cta_url ); ?>" class="page-intro__cta-link">
                                    <?php echo esc_html( $cta_label ); ?>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <span class="page-intro__media-overlay" aria-hidden="true"></span>
                </div>
            <?php endif; ?>

    </div>
</section>
