<?php
/**
 * Template Part: Page Bestsellers Section
 *
 * Renders a row of Bokun tour cards.
 * Accepts $args:
 *   'limit'         int     Number of cards to show (default 3)
 *   'heading'       string  Section heading (default 'Our Bestsellers')
 *   'subheading'    string  Optional subheading
 *   'show_trust'    bool    Show inline trust pills (default true)
 *
 * Usage:
 *   get_template_part( 'template-parts/sections/page-bestsellers', null, [
 *       'limit'      => 4,
 *       'heading'    => 'Popular Tours',
 *       'show_trust' => false,
 *   ] );
 */

$limit      = (int)  ( $args['limit']      ?? 3 );
$heading    = (string) ( $args['heading']    ?? __( 'Our Bestsellers', 'bti-travel' ) );
$subheading = (string) ( $args['subheading'] ?? '' );
$show_trust = (bool)   ( $args['show_trust'] ?? true );

$tours = bti_get_bokun_tours( $limit );
?>

<section class="page-bestsellers section-pad">
    <div class="container">

        <?php if ( $heading ) : ?>
            <div class="page-bestsellers__header">
                <h2 class="page-bestsellers__heading"><?php echo esc_html( $heading ); ?></h2>
                <?php if ( $subheading ) : ?>
                    <p class="page-bestsellers__sub"><?php echo esc_html( $subheading ); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ( $show_trust ) : ?>
            <div class="trust-pills">
                <span class="trust-pill">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                    Free cancellation
                </span>
                <span class="trust-pill">
                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                    5-star rated
                </span>
                <span class="trust-pill">
                    <i class="bi bi-person-check" aria-hidden="true"></i>
                    Local expert guides
                </span>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $tours ) ) : ?>
            <div class="tour-cards-grid row g-4">
                <?php foreach ( $tours as $tour ) :
                    $img_url     = esc_url( $tour['image_url'] );
                    $title       = esc_html( $tour['title'] );
                    $duration    = esc_html( $tour['duration'] );
                    $location    = esc_html( $tour['location'] );
                    $price       = esc_html( $tour['price'] );
                    $currency    = esc_html( $tour['currency'] );
                    $rating      = (float) $tour['rating'];
                    $reviews     = (int) $tour['reviews'];
                    $badge       = esc_html( $tour['badge'] );
                    $booking_url = esc_url( $tour['booking_url'] );
                    $next_avail  = esc_html( $tour['next_available'] ?? '' );
                ?>
                    <div class="col-12 col-md-6 col-lg-<?php echo ( $limit <= 2 ? '6' : '4' ); ?>">
                        <article class="tour-card tour-card--overlay h-100">

                            <?php /* Background image */ ?>
                            <div class="tour-card__bg" aria-hidden="true">
                                <?php if ( $img_url ) : ?>
                                    <img src="<?php echo $img_url; ?>" alt="<?php echo $title; ?>" loading="lazy">
                                <?php endif; ?>
                            </div>

                            <?php /* Card content overlay */ ?>
                            <div class="tour-card__content">

                                <?php /* Top section: badge + title + location */ ?>
                                <div class="tour-card__top">
                                    <?php if ( $badge ) : ?>
                                        <span class="tour-card__badge"><?php echo $badge; ?></span>
                                    <?php endif; ?>
                                    <h3 class="tour-card__title"><?php echo $title; ?></h3>
                                    <?php if ( $location ) : ?>
                                        <p class="tour-card__location">
                                            <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                            <?php echo $location; ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <?php /* Frosted glass panel: meta + footer */ ?>
                                <div class="tour-card__panel">

                                    <?php if ( $rating > 0 || $next_avail ) : ?>
                                        <div class="tour-card__meta-row">
                                            <?php if ( $rating > 0 ) : ?>
                                                <span class="tour-card__rating">
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <?php echo number_format( $rating, 1 ); ?>
                                                    <?php if ( $reviews > 0 ) : ?>
                                                        <span class="tour-card__reviews">(<?php echo number_format( $reviews ); ?>)</span>
                                                    <?php endif; ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if ( $next_avail ) : ?>
                                                <span class="tour-card__avail">
                                                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                                                    <?php echo $next_avail; ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ( $duration ) : ?>
                                        <div class="tour-card__duration-row">
                                            <i class="bi bi-clock" aria-hidden="true"></i>
                                            <?php echo $duration; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="tour-card__footer">
                                        <div class="tour-card__price">
                                            <?php if ( $price ) : ?>
                                                <span class="tour-card__price-from">From</span>
                                                <span class="tour-card__price-amt"><?php echo $currency; ?> <?php echo $price; ?></span>
                                            <?php else : ?>
                                                <span class="tour-card__price-amt">Contact us</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ( $booking_url ) : ?>
                                            <a href="<?php echo $booking_url; ?>" class="tour-card__cta btn btn-primary btn-sm stretched-link">
                                                Book Now
                                            </a>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>

                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else : ?>
            <p class="text-muted"><?php esc_html_e( 'Tours are loading — check back soon.', 'bti-travel' ); ?></p>
        <?php endif; ?>

    </div>
</section>
