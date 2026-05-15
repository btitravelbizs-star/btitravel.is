<?php
/**
 * Template Part: Page Bestsellers Section
 *
 * Renders a row of Bokun tour cards.
 * Accepts $args:
 *   'limit'         int     Number of cards to show (default 3; 0 = no limit)
 *   'heading'       string  Section heading (default 'Our Bestsellers')
 *   'subheading'    string  Optional subheading
 *   'show_trust'    bool    Show inline trust pills (default true)
 *   'list_option'   string  Option key holding a Bokun Product List ID (e.g. 'bti_bokun_list_minibus').
 *                           When provided, tours are pulled from that list.
 *                           Falls back to the generic channel feed when empty/unset.
 *
 * Usage:
 *   get_template_part( 'template-parts/sections/page-bestsellers', null, [
 *       'limit'       => 4,
 *       'heading'     => 'Popular Tours',
 *       'list_option' => 'bti_bokun_list_minibus',
 *   ] );
 */

$limit       = (int)    ( $args['limit']       ?? 3 );
$heading     = (string) ( $args['heading']     ?? __( 'Our Bestsellers', 'bti-travel' ) );
$subheading  = (string) ( $args['subheading']  ?? '' );
$show_trust  = (bool)   ( $args['show_trust']  ?? true );
$list_option = (string) ( $args['list_option'] ?? '' );

if ( $list_option !== '' ) {
    $list_id = (int) get_option( $list_option, 0 );
    $tours   = $list_id ? bti_get_bokun_product_list( $list_id ) : [];
    if ( $limit > 0 && count( $tours ) > $limit ) {
        $tours = array_slice( $tours, 0, $limit );
    }
} else {
    $tours = bti_get_bokun_tours( $limit );
}
?>

<section class="private-tours-listing page-bestsellers section-pad p-4 p-xxl-5">
    <div class="container-fluid p-0 p-xxl-5">

        <!-- ── Section heading + trust pills ── -->
        <?php if ( $heading || $show_trust ) : ?>
            <div class="private-tours-listing__header py-3 pt-xl-3 pb-xl-5 py-xxl-0">
                <?php if ( $heading ) : ?>
                    <h2 class="private-tours-listing__heading"><?php echo esc_html( $heading ); ?></h2>
                <?php endif; ?>

                <?php if ( $show_trust ) : ?>
                    <div class="private-tours-listing__trust">
                        <span class="private-tours-listing__trust-pill">
                            <i class="bi bi-shield-check" aria-hidden="true"></i>
                            <?php esc_html_e( 'Best Practice Guarantee', 'bti-travel' ); ?>
                        </span>
                        <span class="private-tours-listing__trust-pill">
                            <i class="bi bi-tag" aria-hidden="true"></i>
                            <?php esc_html_e( 'Easy Booking', 'bti-travel' ); ?>
                        </span>
                        <span class="private-tours-listing__trust-pill">
                            <i class="bi bi-credit-card" aria-hidden="true"></i>
                            <?php esc_html_e( 'Flexible Cancellation', 'bti-travel' ); ?>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- ── Tour grid ── -->
        <?php if ( ! empty( $tours ) ) : ?>
            <div class="tour-cards-grid row g-4 my-xxl-5 py-xxl-5">
                <?php foreach ( $tours as $tour ) : ?>
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                        <?php get_template_part( 'template-parts/components/tour-card', null, [
                            'tour'          => $tour,
                            'extra_classes' => 'h-100',
                        ] ); ?>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else : ?>
            <p class="text-muted"><?php esc_html_e( 'Tours are loading — check back soon.', 'bti-travel' ); ?></p>
        <?php endif; ?>

        <?php if ( $subheading ) : ?>
            <h3 class="page-bestsellers__sub pt-4 pt-xxl-0"><?php echo esc_html( $subheading ); ?></h3>
        <?php endif; ?>

    </div>
</section>
