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

$eyebrow        = get_field( 'intro_eyebrow' );
$heading        = get_field( 'intro_heading' );
$body           = get_field( 'intro_body' );
$image          = get_field( 'intro_image' );
$cta_label      = get_field( 'intro_cta_label' );
$cta_url        = get_field( 'intro_cta_url' );
$partner_label  = get_field( 'intro_partner_label' );
$partner_logos  = get_field( 'intro_partner_logos' );

if ( ! $heading && ! $body ) return;
?>

<section class="page-intro section-pad">
    <div class="container">
        <div class="page-intro__inner">

            <?php /* ── Left column: text ── */ ?>
            <div class="page-intro__text">
                <?php if ( $eyebrow ) : ?>
                    <span class="page-intro__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
                <?php endif; ?>

                <?php if ( $heading ) : ?>
                    <h2 class="page-intro__heading"><?php echo esc_html( $heading ); ?></h2>
                <?php endif; ?>

                <?php if ( $body ) : ?>
                    <div class="page-intro__body">
                        <?php echo wp_kses_post( $body ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( $partner_logos ) : ?>
                    <div class="page-intro__partners">
                        <?php if ( $partner_label ) : ?>
                            <p class="page-intro__partners-label"><?php echo esc_html( $partner_label ); ?></p>
                        <?php endif; ?>
                        <div class="page-intro__partners-logos">
                            <?php foreach ( $partner_logos as $logo ) : ?>
                                <img
                                    src="<?php echo esc_url( $logo['url'] ); ?>"
                                    alt="<?php echo esc_attr( $logo['alt'] ); ?>"
                                    width="<?php echo esc_attr( $logo['width'] ); ?>"
                                    height="<?php echo esc_attr( $logo['height'] ); ?>"
                                    loading="lazy"
                                >
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ( $cta_label && $cta_url ) : ?>
                    <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn-primary page-intro__cta">
                        <?php echo esc_html( $cta_label ); ?>
                    </a>
                <?php endif; ?>
            </div>

            <?php /* ── Right column: media card ── */ ?>
            <?php if ( $image ) : ?>
                <div class="page-intro__media">
                    <img
                        src="<?php echo esc_url( $image['sizes']['bti-card'] ?? $image['url'] ); ?>"
                        alt="<?php echo esc_attr( $image['alt'] ); ?>"
                        width="600"
                        height="450"
                        loading="lazy"
                        class="page-intro__media-img"
                    >
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
