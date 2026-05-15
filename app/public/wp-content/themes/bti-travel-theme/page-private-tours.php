<?php
/**
 * Template Name: Private Tours
 * Template Post Type: page
 */

get_header();
get_template_part( 'template-parts/sections/hero-static' );
get_template_part( 'template-parts/sections/page-intro' );


// ── Tour Listing ─────────────────────────────────────────────────
// Driven by Bokun Product Lists (Bokun admin → Settings → Product Lists).
// Configure the list IDs in WP Admin → Settings → Bokun.
$main_list_id     = (int) get_option( 'bti_bokun_list_private_tours', 0 );
$featured_list_id = (int) get_option( 'bti_bokun_list_private_tours_featured', 0 );

$main_tours     = $main_list_id     ? bti_get_bokun_product_list( $main_list_id )     : [];
$featured_tours = $featured_list_id ? bti_get_bokun_product_list( $featured_list_id ) : [];

// Featured card: first product from the Featured list, else first from the main list.
$featured = $featured_tours[0] ?? ( $main_tours[0] ?? null );
// Main grid: all products from the main list (minus the featured if we fell back to it).
$rest = ( $featured_tours[0] ?? null ) ? $main_tours : array_slice( $main_tours, 1 );

if ( $featured ) :
?>

<section class="private-tours-listing section-pad p-4 p-xxl-5" id="tours-listing">
    <div class="container-fluid p-0 p-xxl-5">

        <!-- ── Section heading + trust pills ── -->
        <div class="private-tours-listing__header py-3 py-xxl-5">
            <h2 class="private-tours-listing__heading"><?php esc_html_e( 'Private Tours', 'bti-travel' ); ?></h2>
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
        </div>

        <!-- ── Featured card ── -->
        <?php
        $ft_img_url     = esc_url( $featured['image_url'] );
        $ft_title       = esc_html( $featured['title'] );
        $ft_duration    = esc_html( $featured['duration'] );
        $ft_location    = esc_html( $featured['location'] );
        $ft_price       = esc_html( $featured['price'] );
        $ft_currency    = esc_html( $featured['currency'] );
        $ft_rating      = 5.0;
        $ft_reviews     = (int)   $featured['reviews'];
        $ft_badge       = esc_html( $featured['badge'] );
        $ft_booking_url = esc_url( $featured['booking_url'] );
        $ft_next_avail  = esc_html( $featured['next_available'] ?? '' );

        $ft_keywords      = ! empty( $featured['keywords'] ) ? (array) $featured['keywords'] : [];
        $ft_category_slug = $ft_keywords
            ? implode( ' ', array_map( static fn( $k ) => sanitize_title( $k ), $ft_keywords ) )
            : sanitize_title( $featured['badge'] );
        $ft_badges = $ft_keywords ?: ( $ft_badge ? [ $ft_badge ] : [] );
        ?>
        <?php $ft_images_uri = get_template_directory_uri() . '/images'; ?>
        <article class="tour-card--featured--hero js-reveal" data-category="<?php echo esc_attr( $ft_category_slug ); ?>">
            <div class="tour-card__bg">
                <?php if ( $ft_img_url ) : ?>
                    <img src="<?php echo $ft_img_url; ?>"
                         alt="<?php echo esc_attr( $featured['title'] ); ?>"
                         loading="lazy">
                <?php else : ?>
                    <div class="placeholder" style="background:linear-gradient(135deg,#0B2A3A,#0B3D2E);"></div>
                <?php endif; ?>
            </div>

            <?php if ( $ft_booking_url ) : ?>
                <a class="tour-card__link"
                   href="<?php echo $ft_booking_url; ?>"
                   aria-label="<?php echo esc_attr( sprintf( __( 'View %s', 'bti-travel' ), $featured['title'] ) ); ?>"
                   tabindex="-1"></a>
            <?php endif; ?>

            <div class="tour-card__content">
                <div class="tour-card__top">
                    <?php if ( $ft_badges ) : ?>
                        <div class="tour-card__badges">
                            <?php foreach ( $ft_badges as $ft_b ) : ?>
                                <span class="tour-card__badge"><?php echo esc_html( $ft_b ); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <h2 class="tour-card__title">
                        <a href="<?php echo $ft_booking_url; ?>"><?php echo $ft_title; ?></a>
                    </h2>

                    <?php if ( $ft_location ) : ?>
                        <p class="tour-card__location">
                            <i class="bi bi-person-walking"></i>
                            <?php printf( esc_html__( 'From %s', 'bti-travel' ), $ft_location ); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ( $ft_rating > 0 ) : ?>
                        <div class="tour-card__rating">
                            <img class="tour-card__rating-logo"
                                 src="<?php echo esc_url( $ft_images_uri . '/review-mini-tripadvisory.svg' ); ?>"
                                 alt="Tripadvisor" width="16" height="10" loading="lazy">
                            <span class="tour-card__rating-score"><?php echo esc_html( number_format( $ft_rating, 1 ) ); ?></span>
                            <span class="tour-card__rating-stars" aria-label="<?php echo esc_attr( sprintf( __( '%s out of 5 stars', 'bti-travel' ), number_format( $ft_rating, 1 ) ) ); ?>">
                                <?php
                                $full = (int) floor( $ft_rating );
                                $half = ( $ft_rating - $full ) >= 0.5;
                                for ( $i = 0; $i < $full; $i++ ) : ?>
                                    <img src="<?php echo esc_url( $ft_images_uri . '/bi-star-fill.svg' ); ?>" alt="" width="14" height="14" loading="lazy">
                                <?php endfor; ?>
                                <?php if ( $half ) : ?>
                                    <img src="<?php echo esc_url( $ft_images_uri . '/bi-star-half.svg' ); ?>" alt="" width="14" height="14" loading="lazy">
                                <?php endif; ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tour-card__panel">
                    <div class="tour-card__panel-row">
                        <span>
                            <i class="bi bi-calendar"></i>
                            <?php echo $ft_next_avail ? $ft_next_avail : esc_html__( 'All Year', 'bti-travel' ); ?>
                        </span>
                        <?php if ( $ft_duration ) : ?>
                            <span>
                                <i class="bi bi-clock"></i>
                                <?php echo $ft_duration; ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="tour-card__footer">
                        <div class="tour-card__price">
                            <?php if ( $ft_price ) : ?>
                                <i class="bi bi-tags"></i>
                                <strong><?php echo $ft_currency; ?></strong> <?php echo $ft_price; ?>
                            <?php else : ?>
                                <strong><?php esc_html_e( 'Contact us', 'bti-travel' ); ?></strong>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo $ft_booking_url; ?>" class="tour-card__btn">
                            <?php esc_html_e( 'Book Now', 'bti-travel' ); ?> <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <!-- ── Filter tabs ── -->
        <?php
        // Collect unique keywords across remaining tours to use as filter tabs.
        $keyword_tabs = [];
        foreach ( $rest as $t ) {
            foreach ( (array) ( $t['keywords'] ?? [] ) as $kw ) {
                if ( $kw && ! in_array( $kw, $keyword_tabs, true ) ) {
                    $keyword_tabs[] = $kw;
                }
            }
        }
        ?>
        <?php if ( ! empty( $keyword_tabs ) ) : ?>
            <div class="tours-filter-tabs d-none d-md-flex" role="tablist" aria-label="<?php esc_attr_e( 'Filter tours by keyword', 'bti-travel' ); ?>">
                <button
                    class="tours-filter-tabs__btn active"
                    data-filter="all"
                    role="tab"
                    aria-selected="true"
                >
                    <?php esc_html_e( 'All Tours', 'bti-travel' ); ?>
                </button>
                <?php foreach ( $keyword_tabs as $kw ) : ?>
                    <button
                        class="tours-filter-tabs__btn"
                        data-filter="<?php echo esc_attr( sanitize_title( $kw ) ); ?>"
                        role="tab"
                        aria-selected="false"
                    >
                        <?php echo esc_html( $kw ); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Mobile-only dropdown variant of the filter tabs -->
            <div class="tours-filter-dropdown dropdown d-block d-md-none">
                <button
                    class="btn btn-light dropdown-toggle rounded-pill w-100 d-flex align-items-center justify-content-between px-4 py-3 tours-filter-dropdown__toggle"
                    type="button"
                    id="toursFilterDropdown"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="true"
                    aria-expanded="false"
                    aria-label="<?php esc_attr_e( 'Filter tours by keyword', 'bti-travel' ); ?>"
                >
                    <span class="tours-filter-dropdown__label"><?php esc_html_e( 'All Tours', 'bti-travel' ); ?></span>
                </button>
                <ul class="dropdown-menu w-100 tours-filter-dropdown__menu" aria-labelledby="toursFilterDropdown">
                    <li>
                        <button
                            type="button"
                            class="dropdown-item active tours-filter-dropdown__item"
                            data-filter="all"
                        >
                            <?php esc_html_e( 'All Tours', 'bti-travel' ); ?>
                        </button>
                    </li>
                    <?php foreach ( $keyword_tabs as $kw ) : ?>
                        <li>
                            <button
                                type="button"
                                class="dropdown-item tours-filter-dropdown__item"
                                data-filter="<?php echo esc_attr( sanitize_title( $kw ) ); ?>"
                            >
                                <?php echo esc_html( $kw ); ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- ── Tour grid ── -->
        <div class="tour-cards-grid row g-4" id="tour-filter-grid">
            <?php foreach ( $rest as $tour ) :
                $tour_kws = ! empty( $tour['keywords'] ) ? (array) $tour['keywords'] : [];
                $cat_slug = esc_attr(
                    $tour_kws
                        ? implode( ' ', array_map( static fn( $k ) => sanitize_title( $k ), $tour_kws ) )
                        : sanitize_title( $tour['badge'] ?? '' )
                );
            ?>
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3 tour-filter-item" data-category="<?php echo $cat_slug; ?>">
                    <?php get_template_part( 'template-parts/components/tour-card', null, [
                        'tour'          => $tour,
                        'extra_classes' => 'h-100',
                    ] ); ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php endif; // end if $featured ?>

<?php

get_template_part( 'template-parts/sections/tripadvisor' );
// get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/footer-gallery' );
get_footer();
