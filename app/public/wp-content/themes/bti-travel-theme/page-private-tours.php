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

<section class="private-tours-listing section-pad py-3 p-xl-5" id="tours-listing">
    <div class="container-fluid p-4 p-xxl-5">

        <!-- ── Section heading + trust pills ── -->
        <div class="private-tours-listing__header py-3 py-xxl-5">
            <h2 class="private-tours-listing__heading"><?php esc_html_e( 'Private Tours', 'bti-travel' ); ?></h2>
            <div class="private-tours-listing__trust">
                <span class="private-tours-listing__trust-pill">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                    <?php esc_html_e( 'Best Price Guarantee  ', 'bti-travel' ); ?>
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
                            <svg class="tour-card__rating-logo" xmlns="http://www.w3.org/2000/svg"
                                 width="16" height="10" viewBox="0 0 16 10" fill="none"
                                 role="img" aria-label="Tripadvisor">
                                <path d="M5.41872 5.78902C5.41872 6.5516 4.78344 7.16985 4 7.16985C3.21656 7.16985 2.58128 6.5516 2.58128 5.78902C2.58128 5.02657 3.21656 4.40819 4 4.40819C4.78344 4.40819 5.41872 5.02657 5.41872 5.78902ZM11.9965 4.40819C11.213 4.40819 10.5778 5.02657 10.5778 5.78902C10.5778 6.5516 11.213 7.16985 11.9965 7.16985C12.7799 7.16985 13.4152 6.5516 13.4152 5.78902C13.4149 5.02693 12.7803 4.40902 11.9972 4.40867L11.9965 4.40819ZM15.9965 5.78902C15.9965 7.93788 14.205 9.68009 11.9965 9.68009C10.9891 9.68179 10.0184 9.31174 9.28029 8.64453L8 10L6.71922 8.64299C5.98108 9.31091 5.0101 9.68149 4.00219 9.67997C1.79528 9.67997 0.00438289 7.93788 0.00438289 5.78891C0.00360169 5.24758 0.119207 4.71209 0.343767 4.21685C0.568328 3.7216 0.896876 3.27756 1.30829 2.91326L0 1.52793H2.90683C5.98253 -0.50931 10.025 -0.50931 13.1007 1.52793H16L14.6918 2.91326C15.1034 3.27751 15.4321 3.72154 15.6568 4.21681C15.8815 4.71208 15.9972 5.24763 15.9965 5.78902ZM6.70656 5.78902C6.70656 4.33485 5.49518 3.15568 4.00097 3.15568C2.50677 3.15568 1.29539 4.33485 1.29539 5.78902C1.29539 7.2432 2.50677 8.42237 4.00097 8.42237C5.49518 8.42237 6.70644 7.2432 6.70656 5.78902ZM11.0022 1.85768C10.0507 1.47191 9.03022 1.27329 7.99951 1.27329C6.96881 1.27329 5.9483 1.47191 4.99687 1.85768C6.70498 2.49394 8 3.98022 8 5.71319C8 3.98034 9.29466 2.49394 11.0022 1.85768ZM14.7028 5.78891C14.7028 4.33461 13.4914 3.15557 11.9972 3.15557C10.503 3.15557 9.29162 4.3345 9.29162 5.78891C9.29162 7.24308 10.503 8.42225 11.9972 8.42225C13.4914 8.42225 14.7028 7.24308 14.7028 5.78891Z" fill="currentColor"/>
                            </svg>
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
        <?php
        // Mobile layout: 1 column when there's a single tour, 2 columns otherwise.
        $is_multi   = count( $rest ) > 1;
        $col_mobile = $is_multi ? 'col-6' : 'col-12';
        $grid_mod   = $is_multi ? ' tour-cards-grid--multi' : ' tour-cards-grid--single';
        ?>
        <div class="tour-cards-grid row g-4<?php echo esc_attr( $grid_mod ); ?>" id="tour-filter-grid">
            <?php foreach ( $rest as $tour ) :
                $tour_kws = ! empty( $tour['keywords'] ) ? (array) $tour['keywords'] : [];
                $cat_slug = esc_attr(
                    $tour_kws
                        ? implode( ' ', array_map( static fn( $k ) => sanitize_title( $k ), $tour_kws ) )
                        : sanitize_title( $tour['badge'] ?? '' )
                );
            ?>
                <div class="<?php echo esc_attr( $col_mobile ); ?> col-sm-6 col-lg-4 col-xl-3 tour-filter-item" data-category="<?php echo $cat_slug; ?>">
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
