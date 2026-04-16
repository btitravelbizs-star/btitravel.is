<?php
/**
 * Template Name: Private Tours
 * Template Post Type: page
 */

get_header();
get_template_part( 'template-parts/sections/hero-static' );
get_template_part( 'template-parts/sections/page-intro' );

// ── Tour Listing ─────────────────────────────────────────────────
$tours = bti_get_bokun_tours( 12 );

if ( ! empty( $tours ) ) :
    $featured = $tours[0];
    $rest     = array_slice( $tours, 1 );
?>

<section class="private-tours-listing section-pad" id="tours-listing">
    <div class="container">

        <!-- ── Featured card ── -->
        <?php
        $ft_img_url     = esc_url( $featured['image_url'] );
        $ft_title       = esc_html( $featured['title'] );
        $ft_desc        = esc_html( $featured['description'] );
        $ft_duration    = esc_html( $featured['duration'] );
        $ft_location    = esc_html( $featured['location'] );
        $ft_price       = esc_html( $featured['price'] );
        $ft_currency    = esc_html( $featured['currency'] );
        $ft_rating      = (float) $featured['rating'];
        $ft_reviews     = (int)   $featured['reviews'];
        $ft_badge       = esc_html( $featured['badge'] );
        $ft_booking_url = esc_url( $featured['booking_url'] );
        $ft_next_avail  = esc_html( $featured['next_available'] ?? '' );
        ?>
        <article class="tour-card--featured" data-category="<?php echo esc_attr( strtolower( $featured['badge'] ) ); ?>">
            <div class="tour-card--featured__media">
                <?php if ( $ft_img_url ) : ?>
                    <a href="<?php echo $ft_booking_url; ?>">
                        <img src="<?php echo $ft_img_url; ?>" alt="<?php echo $ft_title; ?>" loading="lazy">
                    </a>
                <?php endif; ?>
                <?php if ( $ft_badge ) : ?>
                    <span class="tour-card--featured__badge"><?php echo $ft_badge; ?></span>
                <?php endif; ?>
            </div>
            <div class="tour-card--featured__body">
                <h2 class="tour-card--featured__title">
                    <?php if ( $ft_booking_url ) : ?>
                        <a href="<?php echo $ft_booking_url; ?>"><?php echo $ft_title; ?></a>
                    <?php else : ?>
                        <?php echo $ft_title; ?>
                    <?php endif; ?>
                </h2>

                <div class="tour-card--featured__meta">
                    <?php if ( $ft_location ) : ?>
                        <span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?php echo $ft_location; ?></span>
                    <?php endif; ?>
                    <?php if ( $ft_duration ) : ?>
                        <span><i class="bi bi-clock" aria-hidden="true"></i> <?php echo $ft_duration; ?></span>
                    <?php endif; ?>
                    <?php if ( $ft_rating > 0 ) : ?>
                        <span>
                            <i class="bi bi-star-fill" aria-hidden="true"></i>
                            <?php echo number_format( $ft_rating, 1 ); ?>
                            <?php if ( $ft_reviews > 0 ) : ?>
                                <span class="tour-card--featured__reviews">(<?php echo number_format( $ft_reviews ); ?>)</span>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                    <?php if ( $ft_next_avail ) : ?>
                        <span><i class="bi bi-calendar3" aria-hidden="true"></i> <?php echo $ft_next_avail; ?></span>
                    <?php endif; ?>
                </div>

                <?php if ( $ft_desc ) : ?>
                    <p class="tour-card--featured__desc"><?php echo $ft_desc; ?></p>
                <?php endif; ?>

                <div class="tour-card--featured__footer">
                    <div class="tour-card--featured__price">
                        <?php if ( $ft_price ) : ?>
                            <span class="tour-card--featured__price-from">From</span>
                            <span class="tour-card--featured__price-amt"><?php echo $ft_currency; ?> <?php echo $ft_price; ?></span>
                        <?php else : ?>
                            <span class="tour-card--featured__price-amt">Contact us</span>
                        <?php endif; ?>
                    </div>
                    <?php if ( $ft_booking_url ) : ?>
                        <a href="<?php echo $ft_booking_url; ?>" class="btn btn-primary">
                            Book Now
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </article>

        <!-- ── Filter tabs ── -->
        <?php
        // Collect unique categories from remaining tours
        $categories = [];
        foreach ( $rest as $t ) {
            $cat = $t['badge'];
            if ( $cat && ! in_array( $cat, $categories, true ) ) {
                $categories[] = $cat;
            }
        }
        ?>
        <?php if ( ! empty( $categories ) ) : ?>
            <div class="tours-filter-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Filter tours by category', 'bti-travel' ); ?>">
                <button
                    class="tours-filter-tabs__btn active"
                    data-filter="all"
                    role="tab"
                    aria-selected="true"
                >
                    <?php esc_html_e( 'All Tours', 'bti-travel' ); ?>
                </button>
                <?php foreach ( $categories as $cat ) : ?>
                    <button
                        class="tours-filter-tabs__btn"
                        data-filter="<?php echo esc_attr( strtolower( $cat ) ); ?>"
                        role="tab"
                        aria-selected="false"
                    >
                        <?php echo esc_html( $cat ); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- ── Tour grid ── -->
        <div class="tour-cards-grid row g-4" id="tour-filter-grid">
            <?php foreach ( $rest as $tour ) :
                $img_url     = esc_url( $tour['image_url'] );
                $title       = esc_html( $tour['title'] );
                $duration    = esc_html( $tour['duration'] );
                $location    = esc_html( $tour['location'] );
                $price       = esc_html( $tour['price'] );
                $currency    = esc_html( $tour['currency'] );
                $rating      = (float) $tour['rating'];
                $reviews     = (int)   $tour['reviews'];
                $badge       = esc_html( $tour['badge'] );
                $booking_url = esc_url( $tour['booking_url'] );
                $next_avail  = esc_html( $tour['next_available'] ?? '' );
                $cat_slug    = esc_attr( strtolower( $tour['badge'] ) );
            ?>
                <div class="col-12 col-md-6 col-lg-4 tour-filter-item" data-category="<?php echo $cat_slug; ?>">
                    <article class="tour-card tour-card--overlay h-100">

                        <div class="tour-card__bg" aria-hidden="true">
                            <?php if ( $img_url ) : ?>
                                <img src="<?php echo $img_url; ?>" alt="<?php echo $title; ?>" loading="lazy">
                            <?php endif; ?>
                        </div>

                        <div class="tour-card__content">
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

    </div>
</section>

<?php endif; // end if tours ?>

<?php
get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/footer-gallery' );
get_template_part( 'template-parts/sections/tripadvisor' );
get_footer();
