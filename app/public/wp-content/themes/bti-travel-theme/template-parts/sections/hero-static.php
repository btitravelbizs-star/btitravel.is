<?php
/**
 * Section: Static Hero Banner
 * Used on all main pages except Home (which uses the Swiper).
 *
 * ACF Fields (registered in inc/acf-fields.php):
 *   hero_badge       — Text   (optional eyebrow label, e.g. "PRIVATE TOURS")
 *   hero_heading     — Text
 *   hero_subheading  — Textarea
 *   hero_bg_image    — Image  (returns array)
 *   hero_cta_label   — Text
 *   hero_cta_url     — URL
 */

$badge    = get_field( 'hero_badge' );
$heading  = get_field( 'hero_heading' );
$sub      = get_field( 'hero_subheading' );
$bg       = get_field( 'hero_bg_image' );
$cta_l    = get_field( 'hero_cta_label' );
$cta_u    = get_field( 'hero_cta_url' );

$bg_url   = $bg['url'] ?? '';
?>
<section class="page-hero"
         style="<?php echo $bg_url ? 'background-image:url(' . esc_url( $bg_url ) . ')' : ''; ?>"
         aria-label="<?php echo esc_attr( $heading ); ?>">
    <div class="page-hero__overlay" aria-hidden="true"></div>
    <div class="page-hero__inner">
        <?php if ( $badge ) : ?>
            <span class="page-hero__badge"><?php echo esc_html( $badge ); ?></span>
        <?php endif; ?>
        <?php if ( $heading ) : ?>
            <h1 class="page-hero__heading"><?php echo esc_html( $heading ); ?></h1>
        <?php endif; ?>
        <?php if ( $sub ) : ?>
            <p class="page-hero__sub"><?php echo esc_html( $sub ); ?></p>
        <?php endif; ?>
        <?php if ( $cta_l && $cta_u ) : ?>
            <a href="<?php echo esc_url( $cta_u ); ?>" class="btn btn-primary page-hero__cta">
                <?php echo esc_html( $cta_l ); ?>
            </a>
        <?php endif; ?>
    </div>
</section>
