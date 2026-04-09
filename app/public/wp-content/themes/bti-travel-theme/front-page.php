<?php
/**
 * Front Page — Back to Iceland Travel
 */
get_header();
?>

<!-- ============================================================
     HERO SWIPER
     ============================================================ -->
<?php
$videos_uri = get_template_directory_uri() . '/videos';

$slides = [
    [
        'video'    => $videos_uri . '/home-hero-private-tours.mp4',
        'title'    => __( 'Private Experiences', 'bti-travel' ),
        'desc'     => __( 'Travel on your own schedule in premium comfort with our expert local driver-guides, off-the-shelf gems or fully custom itineraries that bring you Back To Iceland.', 'bti-travel' ),
        'cta_text' => __( 'Explore Private Tours', 'bti-travel' ),
        'cta_href' => home_url( '/private-tours' ),
    ],
    [
        'video'    => $videos_uri . '/hero-minibus-day-tours.mp4',
        'title'    => __( 'Mini Bus Day Tours', 'bti-travel' ),
        'desc'     => __( 'Experience Iceland\'s magic on comfortable, clean, and safe minibus day tours operated by our trusted local partners. Discover hidden gems and iconic landscapes with ease.', 'bti-travel' ),
        'cta_text' => __( 'Explore Mini Bus Day Tours', 'bti-travel' ),
        'cta_href' => home_url( '/minibus-day-tours' ),
    ],
    [
        'video'    => $videos_uri . '/hero-tailor-made-tours.mp4',
        'title'    => __( 'Tailor Made Tours', 'bti-travel' ),
        'desc'     => __( 'Design your perfect Icelandic adventure from scratch. We craft every detail around your schedule, interests, and group — no compromises.', 'bti-travel' ),
        'cta_text' => __( 'Explore Tailor Made Tours', 'bti-travel' ),
        'cta_href' => home_url( '/tailor-made-tours' ),
    ],
    [
        'video'    => $videos_uri . '/hero-private-transfer.mp4',
        'title'    => __( 'Private Transfer', 'bti-travel' ),
        'desc'     => __( 'Start your Iceland adventure the right way with a private airport transfer to your accommodation in Reykjavik. Reliable, comfortable, and personal.', 'bti-travel' ),
        'cta_text' => __( 'Explore Private Airport Transfer', 'bti-travel' ),
        'cta_href' => home_url( '/private-transfer' ),
    ],
];
?>
<section class="hero-swiper swiper" id="home" role="banner" aria-label="<?php esc_attr_e( 'Hero banner', 'bti-travel' ); ?>">
    <div class="swiper-wrapper">

        <?php foreach ( $slides as $i => $slide ) : ?>
        <div class="swiper-slide hero-slide">

            <!-- Video background -->
            <video class="hero-slide__video"
                   autoplay muted loop playsinline
                   <?php echo $i > 0 ? 'preload="none"' : 'preload="auto"'; ?>>
                <source src="<?php echo esc_url( $slide['video'] ); ?>" type="video/mp4">
            </video>

            <!-- Hero contents -->
            <div class="hero-slide__contents container-fluid text-center p-0 m-0 p-lg-5 p-sm-3">
                <div class="row p-0">
                    <div class="col-12 p-0 m-0">
                        <!-- Top: DISCOVER ICELAND + subtitle -->
                        <div class="hero-slide__top<?php echo $i > 0 ? ' hero-slide__top--visible' : ''; ?>">
                            <h1 class="hero-slide__discover m-0 p-0"><?php esc_html_e( 'Discover Iceland', 'bti-travel' ); ?></h1>
                            <p class="hero-slide__sub"><?php esc_html_e( 'All adventures departing from', 'bti-travel' ); ?> <i class="bi bi-geo"></i> <?php esc_html_e( 'Reykjavik to the most beautiful places in Iceland', 'bti-travel' ); ?></p>
                        </div>
                    </div>
                </div>
                <!-- Bottom bar -->
                <div class="hero-slide__bottom row p-0 p-lg-5 p-sm-3 align-items-end">
                
                    <!-- Left: slide-specific content -->
                    <div class="hero-slide__left col-6 col-lg-6 text-start text-lg-left">
                        <h2 class="hero-slide__title pb-3 m-0"><?php echo esc_html( $slide['title'] ); ?></h2>
                        <p class="hero-slide__desc pb-4"><?php echo esc_html( $slide['desc'] ); ?></p>
                        <a href="<?php echo esc_url( $slide['cta_href'] ); ?>" class="hero-slide__cta">
                            <div class="hero-slide__cta-content">
                                <div class="hero-slide__cta-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.5 12C1.5 11.8011 1.57902 11.6103 1.71967 11.4696C1.86032 11.329 2.05109 11.25 2.25 11.25H19.9395L15.219 6.53097C15.0782 6.39014 14.9991 6.19913 14.9991 5.99997C14.9991 5.80081 15.0782 5.6098 15.219 5.46897C15.3598 5.32814 15.5508 5.24902 15.75 5.24902C15.9492 5.24902 16.1402 5.32814 16.281 5.46897L22.281 11.469C22.3508 11.5386 22.4063 11.6214 22.4441 11.7125C22.4819 11.8036 22.5013 11.9013 22.5013 12C22.5013 12.0986 22.4819 12.1963 22.4441 12.2874C22.4063 12.3785 22.3508 12.4613 22.281 12.531L16.281 18.531C16.1402 18.6718 15.9492 18.7509 15.75 18.7509C15.5508 18.7509 15.3598 18.6718 15.219 18.531C15.0782 18.3901 14.9991 18.1991 14.9991 18C14.9991 17.8008 15.0782 17.6098 15.219 17.469L19.9395 12.75H2.25C2.05109 12.75 1.86032 12.671 1.71967 12.5303C1.57902 12.3896 1.5 12.1989 1.5 12Z" fill="#228257"/>
                                    </svg>
                                </div>
                                <span class="hero-slide__cta-label"><?php echo esc_html( $slide['cta_text'] ); ?></span>
                            </div>
                        </a>
                    </div>

                    <!-- Right: TripAdvisor award + rating -->
                    <div class="hero-slide__right col-6 col-lg-6 text-end text-lg-right">
                        <?php $img_uri = get_template_directory_uri() . '/images'; ?>

                        <!-- Card 1: Tripadvisor Travelers' Choice -->
                        <div class="hbadge hbadge--ta">
                            <div class="hbadge__logo">
                                <img src="<?php echo esc_url( "$img_uri/travellerchoice-white-mini.svg" ); ?>"
                                    alt="Tripadvisor" width="64" height="64" loading="lazy">
                            </div>
                            <div class="hbadge__text text-start">
                                <span class="hbadge__title"><?php esc_html_e( "Tripadvisor Travelers' Choice Awards", 'bti-travel' ); ?></span>
                                <span class="hbadge__sub"><?php esc_html_e( 'Best of the best in Iceland: 2016 - 2025', 'bti-travel' ); ?></span>
                            </div>
                        </div>

                        <!-- Card 2: Rating -->
                        <div class="hbadge hbadge--rating">
                            <!-- Score + laurel branches -->
                            <div class="hbadge__score-wrap">
                                <img src="<?php echo esc_url( "$img_uri/review-branch-right.svg" ); ?>"
                                    class="hbadge__branch" alt="" aria-hidden="true" width="24" loading="lazy">
                                <span class="hbadge__score">4.9</span>
                                <img src="<?php echo esc_url( "$img_uri/review-branch-left.svg" ); ?>"
                                    class="hbadge__branch" alt="" aria-hidden="true" width="24" loading="lazy">
                            </div>
                            <!-- Divider -->
                            <div class="hbadge__divider" aria-hidden="true"></div>
                            <!-- Review block -->
                            <div class="hbadge__review">
                                <!-- Row 1: avatars + count + stars -->
                                <div class="hbadge__review-top">
                                    <div class="hbadge__avatars">
                                        <?php
                                        $avatars_uri  = get_template_directory_uri() . '/images/Avatar';
                                        $hero_avatars = [ 'Aaron-Buxton', 'Beth-Davies', 'Babak-Shammas', 'Daniela-Mandera', 'Jay-Doliente' ];
                                        foreach ( $hero_avatars as $av ) :
                                        ?>
                                        <img src="<?php echo esc_url( "$avatars_uri/$av.svg" ); ?>"
                                            alt="<?php echo esc_attr( $av ); ?>" width="40" height="40" loading="lazy">
                                        <?php endforeach; ?>
                                    </div>
                                    <span class="hbadge__count">1,000+</span>
                                    <div class="hbadge__stars">
                                        <?php
                                        $star_fill = esc_url( get_template_directory_uri() . '/images/bi-star-fill.svg' );
                                        $star_half = esc_url( get_template_directory_uri() . '/images/bi-star-half.svg' );
                                        for ( $s = 0; $s < 4; $s++ ) :
                                        ?>
                                        <img src="<?php echo $star_fill; ?>" alt="" width="22" height="22" aria-hidden="true">
                                        <?php endfor; ?>
                                        <img src="<?php echo $star_half; ?>" alt="" width="22" height="22" aria-hidden="true">
                                    </div>
                                </div>
                                <!-- Row 2: label -->
                                <span class="hbadge__label"><?php esc_html_e( "Iceland's Top-rated Experience Provider", 'bti-travel' ); ?></span>
                            </div>
                        </div>
                    </div><!-- /.hero-slide__right -->

                </div><!-- /.hero-slide__bottom -->
            </div><!-- /.hero-slide__contents -->
            

            <!-- Overlay -->
            <div class="hero-slide__overlay"></div>
        </div>
        <?php endforeach; ?>

    </div><!-- /.swiper-wrapper -->

    <!-- Pagination bullets -->
    <div class="swiper-pagination hero-swiper__pagination" aria-hidden="true"></div>

</section>

<!-- ============================================================
     PUFFIN SECTION — YOUR JOURNEY / OUR EXPERTISE
     ============================================================ -->
<?php
$img_uri         = get_template_directory_uri() . '/images';
$avatar_uri      = $img_uri . '/Avatar';
$avatars         = [ 'Aaron-Buxton', 'Babak-Shammas', 'Beth-Davies', 'Daniela-Mandera', 'Jay-Doliente' ];
$featured_img_id = 34; // back-to-iceland_1573665808.webp
// Slides = all "Puffin Section" folder images except the featured
$all_puffin_ids  = bti_get_filebird_gallery( 'Puffin Section' );
$puffin_slide_ids = array_filter( $all_puffin_ids, fn( $id ) => $id !== $featured_img_id );
?>
<section class="puffin-section">

    <!-- ① Action row -->
    <div class="puffin-section__action js-reveal">
        <h2 class="puffin-section__headline">
            <?php esc_html_e( 'YOUR JOURNEY', 'bti-travel' ); ?><br>
            <?php esc_html_e( 'OUR EXPERTISE', 'bti-travel' ); ?>
        </h2>
        <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="puffin-section__cta">
            <div class="puffin-section__cta-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M1.5 12C1.5 11.8011 1.57902 11.6103 1.71967 11.4697C1.86032 11.329 2.05109 11.25 2.25 11.25H19.9395L15.219 6.53003C15.0782 6.38921 14.9991 6.1982 14.9991 5.99903C14.9991 5.79987 15.0782 5.60886 15.219 5.46803C15.3598 5.3272 15.5508 5.24808 15.75 5.24808C15.9492 5.24808 16.1402 5.3272 16.281 5.46803L22.281 11.468C22.3508 11.5376 22.4063 11.6204 22.4441 11.7115C22.4819 11.8026 22.5013 11.9003 22.5013 11.999C22.5013 12.0977 22.4819 12.1954 22.4441 12.2865C22.4063 12.3776 22.3508 12.4604 22.281 12.53L16.281 18.53C16.1402 18.6708 15.9492 18.7499 15.75 18.7499C15.5508 18.7499 15.3598 18.6708 15.219 18.53C15.0782 18.3892 14.9991 18.1982 14.9991 17.999C14.9991 17.7998 15.0782 17.6088 15.219 17.468L19.9395 12.75H2.25C2.05109 12.75 1.86032 12.671 1.71967 12.5303C1.57902 12.3897 1.5 12Z" fill="#228257"/>
                </svg>
            </div>
            <div class="puffin-section__cta-text">
                <span class="puffin-section__cta-read"><?php esc_html_e( 'Read More', 'bti-travel' ); ?></span>
                <span class="puffin-section__cta-about"><?php esc_html_e( 'About Us', 'bti-travel' ); ?></span>
            </div>
        </a>
    </div>

    <!-- ② Slide Gallery (full-bleed, horizontal scroll) -->
    <div class="puffin-section__gallery js-reveal">

        <!-- Slides: scrollable strip (Featured card + gallery images) -->
        <div class="puffin-section__slides">

            <!-- Featured card -->
            <div class="puffin-section__featured">
                <?php
                $feat_src = wp_get_attachment_image_src( $featured_img_id, 'bti-hero' );
                if ( $feat_src ) :
                ?>
                <img class="puffin-section__featured-img"
                     src="<?php echo esc_url( $feat_src[0] ); ?>"
                     alt="<?php esc_attr_e( 'Back to Iceland guides', 'bti-travel' ); ?>"
                     width="<?php echo esc_attr( $feat_src[1] ); ?>"
                     height="<?php echo esc_attr( $feat_src[2] ); ?>"
                     loading="lazy">
                <?php else : ?>
                <div class="puffin-section__featured-img" style="background:#0B3A5F;"></div>
                <?php endif; ?>

                <!-- Ellipse gradient overlay (bottom-left, matches Figma) -->
                <div class="puffin-section__featured-ellipse" aria-hidden="true"></div>

                <!-- Content body -->
                <div class="puffin-section__featured-body">
                    <!-- Top: avatars + Tripadvisor rating -->
                    <div class="puffin-section__featured-top">
                        <div class="puffin-section__avatars" aria-label="<?php esc_attr_e( 'Our guides', 'bti-travel' ); ?>">
                            <?php foreach ( array_reverse( $avatars ) as $avatar ) : ?>
                            <img class="puffin-section__avatar"
                                 src="<?php echo esc_url( "$avatar_uri/$avatar.svg" ); ?>"
                                 alt="<?php echo esc_attr( str_replace( '-', ' ', $avatar ) ); ?>"
                                 width="32" height="32" loading="lazy">
                            <?php endforeach; ?>
                        </div>
                        <div class="puffin-section__rating" aria-label="<?php esc_attr_e( '4.9 out of 5 on Tripadvisor', 'bti-travel' ); ?>">
                            <img src="<?php echo esc_url( "$img_uri/footer-icon-tripadvisory.svg" ); ?>" alt="Tripadvisor" width="24" height="16" loading="lazy">
                            <span class="puffin-section__rating-score">4.9</span>
                            <div class="puffin-section__stars" aria-hidden="true">
                                <?php for ( $i = 0; $i < 4; $i++ ) : ?>
                                <img src="<?php echo esc_url( "$img_uri/bi-star-fill.svg" ); ?>" alt="" width="16" height="16">
                                <?php endfor; ?>
                                <img src="<?php echo esc_url( "$img_uri/bi-star-half.svg" ); ?>" alt="" width="16" height="16">
                            </div>
                        </div>
                    </div>
                    <!-- Bottom: headline -->
                    <h3 class="puffin-section__featured-title">
                        <?php esc_html_e( 'You are in', 'bti-travel' ); ?><br>
                        <?php esc_html_e( 'good hands!', 'bti-travel' ); ?>
                    </h3>
                </div>
            </div>

            <!-- Gallery images -->
            <?php foreach ( $puffin_slide_ids as $slide_id ) :
                $img_src = wp_get_attachment_image_src( $slide_id, 'bti-card' );
                if ( ! $img_src ) continue;
                $alt = get_post_meta( $slide_id, '_wp_attachment_image_alt', true ) ?: get_the_title( $slide_id );
            ?>
            <div class="puffin-section__slide">
                <img class="puffin-section__slide-img"
                     src="<?php echo esc_url( $img_src[0] ); ?>"
                     alt="<?php echo esc_attr( $alt ); ?>"
                     width="<?php echo esc_attr( $img_src[1] ); ?>"
                     height="<?php echo esc_attr( $img_src[2] ); ?>"
                     loading="lazy">
            </div>
            <?php endforeach; ?>

        </div>

    </div>

    <!-- ③ Bottom row: description + Tripadvisor badge -->
    <div class="puffin-section__bottom js-reveal">
        <div class="puffin-section__desc-group">
            <p class="puffin-section__desc pb-4">
                <?php esc_html_e( 'Our private tours, operated directly by Back To Iceland, use late-model vehicles such as Sprinters, V-Classes, Suburbans, Land Rovers, and Land Cruisers ensuring a comfortable, flexible, and personalized experience. Our driver-guides are professional and knowledgeable, ensuring your trip is enjoyable, stress-free, and unforgettable. ', 'bti-travel' ); ?>
            </p>
            <p class="puffin-section__desc">
                <?php esc_html_e( 'Our minibus day tours are operated by our carefully selected and trusted local partners, who meet the same high standards of safety, reliability, and service that we value.', 'bti-travel' ); ?>
            </p>
        </div>
        <div class="puffin-section__ta">
            <div class="puffin-section__ta-logo">
                <img src="<?php echo esc_url( "$img_uri/travellerchoice-620.svg" ); ?>"
                     alt="Tripadvisor Travelers' Choice"
                     width="164" loading="lazy">
                <span class="puffin-section__ta-years"><?php esc_html_e( '2016 - 2025', 'bti-travel' ); ?></span>
            </div>
            <div class="puffin-section__ta-info">
                <p class="puffin-section__ta-title">
                    <?php esc_html_e( 'Tripadvisor', 'bti-travel' ); ?><br>
                    <?php esc_html_e( "Travelers' Choice", 'bti-travel' ); ?><br>
                    <?php esc_html_e( 'Awards 2025', 'bti-travel' ); ?>
                </p>
                <a href="https://www.tripadvisor.com/Attraction_Review-g189970-d3249527-Reviews-Back_to_Iceland_Travel.html"
                   class="puffin-section__ta-visit"
                   target="_blank" rel="noopener noreferrer">
                    <span><?php esc_html_e( 'VISIT US', 'bti-travel' ); ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none" aria-hidden="true">
                        <path d="M1 1L5 5L1 9" stroke="#161B19" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <img src="<?php echo esc_url( "$img_uri/tripadvisor-wordmark.svg" ); ?>" alt="Tripadvisor" width="104" height="16" loading="lazy">
                </a>
            </div>
        </div>
    </div>

</section>

<!-- ============================================================
     OUR BESTSELLERS PRIVATE TOURS
     ============================================================ -->
<section class="section" id="private-tours">
    <div class="container-xl">

        <div class="section-header">
            <div>
                <div class="section-label"><?php esc_html_e( 'Private &amp; Personal Experiences', 'bti-travel' ); ?></div>
                <h2 class="section-title"><?php esc_html_e( 'Our Bestsellers Private Tours', 'bti-travel' ); ?></h2>
            </div>
            <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="view-all-link">
                <?php esc_html_e( 'View all tours', 'bti-travel' ); ?>
            </a>
        </div>

        <?php
        // ── Source 1: Bokun live data ──────────────────────────────────
        $bokun_tours   = bti_get_bokun_tours( 3 );
        $use_bokun     = ! empty( $bokun_tours );

        // ── Source 2: WordPress tour posts ────────────────────────────
        $wp_tours = null;
        if ( ! $use_bokun ) {
            $wp_tours = new WP_Query( [
                'post_type'      => 'tour',
                'posts_per_page' => 3,
                'post_status'    => 'publish',
            ] );
        }
        ?>

        <div class="tours-grid">

        <?php if ( $use_bokun ) : ?>
            <?php foreach ( $bokun_tours as $tour ) : ?>
            <article class="tour-card js-reveal">
                <div class="tour-card__image">
                    <?php if ( ! empty( $tour['image_url'] ) ) : ?>
                        <img src="<?php echo esc_url( $tour['image_url'] ); ?>"
                             alt="<?php echo esc_attr( $tour['title'] ); ?>"
                             loading="lazy">
                    <?php else : ?>
                        <div class="placeholder" style="background:linear-gradient(135deg,#0B2A3A,#0B3D2E); min-height:200px;"></div>
                    <?php endif; ?>
                    <span class="tour-card__badge"><?php echo esc_html( $tour['badge'] ); ?></span>
                </div>
                <div class="tour-card__body">
                    <?php if ( $tour['rating'] > 0 ) : ?>
                    <div class="tour-card__rating">
                        <span class="stars"><?php echo str_repeat( '★', min( 5, (int) round( $tour['rating'] ) ) ); ?></span>
                        <span class="count">
                            <?php echo esc_html( number_format( $tour['rating'], 1 ) ); ?>
                            <?php if ( $tour['reviews'] > 0 ) : ?>
                                (<?php echo esc_html( $tour['reviews'] ); ?> <?php esc_html_e( 'reviews', 'bti-travel' ); ?>)
                            <?php endif; ?>
                        </span>
                    </div>
                    <?php endif; ?>

                    <h3 class="tour-card__title">
                        <a href="<?php echo esc_url( $tour['booking_url'] ?: home_url( '/tours' ) ); ?>">
                            <?php echo esc_html( $tour['title'] ); ?>
                        </a>
                    </h3>

                    <div class="tour-card__meta">
                        <?php if ( $tour['duration'] ) : ?>
                            <span>⏱ <?php echo esc_html( $tour['duration'] ); ?></span>
                        <?php endif; ?>
                        <?php if ( ! empty( $tour['next_available'] ) ) : ?>
                            <span class="tour-card__avail">📅 <?php echo esc_html( $tour['next_available'] ); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="tour-card__footer">
                        <div class="tour-card__price">
                            <?php if ( $tour['price'] ) : ?>
                                <span><?php esc_html_e( 'From', 'bti-travel' ); ?></span>
                                <strong><?php echo esc_html( $tour['currency'] . ' ' . $tour['price'] ); ?></strong>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo esc_url( $tour['booking_url'] ?: home_url( '/tours' ) ); ?>"
                           class="tour-card__btn"
                           <?php if ( $tour['booking_url'] ) echo 'target="_blank" rel="noopener"'; ?>>
                            <?php esc_html_e( 'Book Now', 'bti-travel' ); ?>
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>

        <?php elseif ( $wp_tours && $wp_tours->have_posts() ) : ?>
            <?php while ( $wp_tours->have_posts() ) : $wp_tours->the_post(); ?>
            <article class="tour-card js-reveal">
                <div class="tour-card__image">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <img src="<?php the_post_thumbnail_url( 'bti-card' ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                    <?php else : ?>
                        <div class="placeholder" style="background:linear-gradient(135deg,#1a3a5f,#0b2a1a); min-height:200px;"></div>
                    <?php endif; ?>
                    <span class="tour-card__badge"><?php esc_html_e( 'Private', 'bti-travel' ); ?></span>
                </div>
                <div class="tour-card__body">
                    <div class="tour-card__rating">
                        <span class="stars">★★★★★</span>
                        <span class="count">(<?php echo esc_html( get_post_meta( get_the_ID(), '_tour_reviews', true ) ?: '48' ); ?>)</span>
                    </div>
                    <h3 class="tour-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="tour-card__meta">⏱ <?php echo esc_html( get_post_meta( get_the_ID(), '_tour_duration', true ) ?: '8 hours' ); ?></div>
                    <div class="tour-card__footer">
                        <div class="tour-card__price">
                            <span><?php esc_html_e( 'From', 'bti-travel' ); ?></span>
                            <?php $price = get_post_meta( get_the_ID(), '_tour_price', true ); ?>
                            <strong><?php echo esc_html( $price ? 'ISK ' . number_format( (float) $price ) : 'ISK 100,000' ); ?></strong>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="tour-card__btn"><?php esc_html_e( 'Book Now', 'bti-travel' ); ?></a>
                    </div>
                </div>
            </article>
            <?php endwhile; wp_reset_postdata(); ?>

        <?php else : ?>
            <?php
            // Static placeholders — shown until Bokun is configured or WP tours added
            $placeholder_private = [
                [ 'title' => 'Private South Coast Tour &amp; Buggy Mountain Adventure', 'duration' => '12 hours', 'price' => '100,000', 'reviews' => '64', 'bg' => 'linear-gradient(135deg,#0B2A3A,#0B3D2E)' ],
                [ 'title' => 'Private Campfire and Story Session Tour',                  'duration' => '4 hours',  'price' => '85,000',  'reviews' => '32', 'bg' => 'linear-gradient(135deg,#1E1A3A,#0B2A3A)' ],
                [ 'title' => 'Private Reykjavik Photo Session Tour',                     'duration' => '3 hours',  'price' => '72,000',  'reviews' => '27', 'bg' => 'linear-gradient(135deg,#1A2A0B,#1E3A5F)' ],
            ];
            foreach ( $placeholder_private as $t ) :
            ?>
            <article class="tour-card js-reveal">
                <div class="tour-card__image">
                    <div class="placeholder" style="background:<?php echo esc_attr( $t['bg'] ); ?>; min-height:200px;"></div>
                    <span class="tour-card__badge"><?php esc_html_e( 'Private', 'bti-travel' ); ?></span>
                </div>
                <div class="tour-card__body">
                    <div class="tour-card__rating">
                        <span class="stars">★★★★★</span>
                        <span class="count">(<?php echo esc_html( $t['reviews'] ); ?>)</span>
                    </div>
                    <h3 class="tour-card__title">
                        <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>"><?php echo $t['title']; ?></a>
                    </h3>
                    <div class="tour-card__meta">⏱ <?php echo esc_html( $t['duration'] ); ?></div>
                    <div class="tour-card__footer">
                        <div class="tour-card__price">
                            <span><?php esc_html_e( 'From', 'bti-travel' ); ?></span>
                            <strong>ISK <?php echo esc_html( $t['price'] ); ?></strong>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="tour-card__btn"><?php esc_html_e( 'Book Now', 'bti-travel' ); ?></a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        <?php endif; ?>

        </div>

        <div class="trust-badges">
            <div class="badge-item"><?php esc_html_e( 'Best Practice Guarantee', 'bti-travel' ); ?></div>
            <div class="badge-item"><?php esc_html_e( 'Easy Booking', 'bti-travel' ); ?></div>
            <div class="badge-item"><?php esc_html_e( 'Flexible Cancellation', 'bti-travel' ); ?></div>
        </div>

    </div>
</section>

<!-- ============================================================
     SIGNATURE MINIBUS DAY TOURS
     ============================================================ -->
<div class="section--gray">
    <div class="split-section__inner">

        <!-- Cards column -->
        <div>
            <div style="margin-bottom:1.75rem;">
                <div class="section-label"><?php esc_html_e( 'Small groups, iconic views', 'bti-travel' ); ?></div>
                <h2 class="section-title"><?php esc_html_e( 'Signature Minibus Day Tours', 'bti-travel' ); ?></h2>
            </div>

            <?php
            $minibus = new WP_Query( [
                'post_type'      => 'tour',
                'posts_per_page' => 3,
                'post_status'    => 'publish',
                'offset'         => 3,
            ] );
            ?>

            <div class="tours-grid" style="--tours-cols:1fr; grid-template-columns:1fr;">
            <?php if ( $minibus->have_posts() ) : ?>
                <?php while ( $minibus->have_posts() ) : $minibus->the_post(); ?>
                <article class="tour-card js-reveal">
                    <div class="tour-card__image">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <img src="<?php the_post_thumbnail_url( 'bti-card' ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        <?php else : ?>
                            <div class="placeholder" style="background:linear-gradient(135deg,#0B3A5F,#1a4a2a); min-height:180px;"></div>
                        <?php endif; ?>
                    </div>
                    <div class="tour-card__body">
                        <div class="tour-card__rating">
                            <span class="stars">★★★★★</span>
                            <span class="count"><?php echo esc_html( get_post_meta( get_the_ID(), '_tour_reviews', true ) ?: '4.5' ); ?></span>
                        </div>
                        <h3 class="tour-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="tour-card__meta">⏱ <?php echo esc_html( get_post_meta( get_the_ID(), '_tour_duration', true ) ?: '12 hours' ); ?></div>
                        <div class="tour-card__footer">
                            <div class="tour-card__price">
                                <span><?php esc_html_e( 'From', 'bti-travel' ); ?></span>
                                <?php
                                $p = get_post_meta( get_the_ID(), '_tour_price', true );
                                echo '<strong>' . esc_html( $p ? 'ISK ' . number_format( (float) $p ) : 'ISK 12,990' ) . '</strong>';
                                ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="tour-card__btn"><?php esc_html_e( 'Book Now', 'bti-travel' ); ?></a>
                        </div>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); ?>

            <?php else : ?>

                <?php
                $placeholder_minibus = [
                    [ 'title' => 'Winter South Coast Day Tour By Minibus',   'duration' => '12 hours', 'price' => '12,990', 'rating' => '4.5', 'bg' => 'linear-gradient(135deg,#0B3A5F,#1a4a2a)' ],
                    [ 'title' => 'Summer South Coast Day Tour 2 Minibus',    'duration' => '12 hours', 'price' => '12,990', 'rating' => '4.7', 'bg' => 'linear-gradient(135deg,#1a4a2a,#0B3A5F)' ],
                    [ 'title' => 'Golden Circle &amp; Kerid Day Tour By Minibus', 'duration' => '9 hours',  'price' => '10,990', 'rating' => '4.8', 'bg' => 'linear-gradient(135deg,#2a3a5f,#1a2a4a)' ],
                ];
                foreach ( $placeholder_minibus as $t ) :
                ?>
                <article class="tour-card js-reveal">
                    <div class="tour-card__image">
                        <div class="placeholder" style="background:<?php echo esc_attr( $t['bg'] ); ?>; min-height:180px;"></div>
                    </div>
                    <div class="tour-card__body">
                        <div class="tour-card__rating">
                            <span class="stars">★★★★★</span>
                            <span class="count"><?php echo esc_html( $t['rating'] ); ?></span>
                        </div>
                        <h3 class="tour-card__title">
                            <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>"><?php echo $t['title']; ?></a>
                        </h3>
                        <div class="tour-card__meta">⏱ <?php echo esc_html( $t['duration'] ); ?></div>
                        <div class="tour-card__footer">
                            <div class="tour-card__price">
                                <span><?php esc_html_e( 'From', 'bti-travel' ); ?></span>
                                <strong>ISK <?php echo esc_html( $t['price'] ); ?></strong>
                            </div>
                            <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="tour-card__btn"><?php esc_html_e( 'Book Now', 'bti-travel' ); ?></a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>

            <?php endif; ?>
            </div>

            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem; margin-top:1.5rem;">
                <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="view-all-link"><?php esc_html_e( 'View all tours', 'bti-travel' ); ?></a>
            </div>

            <div class="trust-badges">
                <div class="badge-item"><?php esc_html_e( 'Best Practice Guarantee', 'bti-travel' ); ?></div>
                <div class="badge-item"><?php esc_html_e( 'Easy Booking', 'bti-travel' ); ?></div>
                <div class="badge-item"><?php esc_html_e( 'Flexible Cancellation', 'bti-travel' ); ?></div>
            </div>
        </div>

        <!-- Text column -->
        <div class="split-section__text js-reveal">
            <p>
                <?php esc_html_e( 'The Minibus Tours are operated by our trusted local partners in small groups using comfortable, door-to-door vehicles, ensuring you enjoy a relaxed, intimate travelling experience.', 'bti-travel' ); ?>
            </p>
            <p>
                <?php esc_html_e( 'We ensure that our professional and highly knowledgeable driver guides are always available to make your journey enjoyable, seamless, and most memorable.', 'bti-travel' ); ?>
            </p>
            <div class="split-section__cert-badges">
                <span class="split-section__cert-badge">✓ NSF Certified</span>
                <span class="split-section__cert-badge">★ Tripadvisor</span>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================
     PRIVATE AIRPORT TRANSFER
     ============================================================ -->
<section class="section" id="airport-transfer">
    <div class="split-section__inner split-section__inner--reversed" style="max-width:1280px; margin-inline:auto; padding-inline:1.5rem; display:grid; gap:3.5rem; align-items:start;">

        <!-- Text column -->
        <div class="split-section__text js-reveal">
            <div class="section-label"><?php esc_html_e( 'Arrive Smoothly, Depart Effortlessly', 'bti-travel' ); ?></div>
            <h2 class="section-title"><?php esc_html_e( 'Private Airport Transfer', 'bti-travel' ); ?></h2>
            <p>
                <?php esc_html_e( 'We offer private airport transfers between your accommodation, Keflavik Airport, Reykjavik, and the Blue Lagoon — and more.', 'bti-travel' ); ?>
            </p>
            <p>
                <?php esc_html_e( 'Our transfers are punctual, safe, and reliably operated by professional drivers in well-maintained, comfortable vehicles for families and groups of all sizes.', 'bti-travel' ); ?>
            </p>
            <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="view-all-link" style="display:inline-flex; margin-top:0.75rem;">
                <?php esc_html_e( 'View all tours', 'bti-travel' ); ?>
            </a>
        </div>

        <!-- Cards column -->
        <div>
            <div class="tours-grid" style="grid-template-columns:1fr;">
                <?php
                $transfers = [
                    [ 'title' => 'Private Transfer to Reykjavik With Stop at Blue Lagoon',          'price' => '85,000', 'reviews' => '52', 'bg' => 'linear-gradient(135deg,#1a3a5f,#2a4a6f)' ],
                    [ 'title' => 'Private Transfer to Reykjavik Airport With Stop at Blue Lagoon',  'price' => '85,000', 'reviews' => '47', 'bg' => 'linear-gradient(135deg,#2a3a5f,#1a4a5f)' ],
                    [ 'title' => 'Private Transfer to Keflavik Airport With Stop at Blue Lagoon',   'price' => '90,000', 'reviews' => '38', 'bg' => 'linear-gradient(135deg,#3a3a5f,#1a3a6f)' ],
                ];
                foreach ( $transfers as $tr ) :
                ?>
                <article class="tour-card js-reveal">
                    <div class="tour-card__image">
                        <div class="placeholder" style="background:<?php echo esc_attr( $tr['bg'] ); ?>; min-height:180px;"></div>
                        <span class="tour-card__badge"><?php esc_html_e( 'Transfer', 'bti-travel' ); ?></span>
                    </div>
                    <div class="tour-card__body">
                        <div class="tour-card__rating">
                            <span class="stars">★★★★★</span>
                            <span class="count">(<?php echo esc_html( $tr['reviews'] ); ?> <?php esc_html_e( 'reviews', 'bti-travel' ); ?>)</span>
                        </div>
                        <h3 class="tour-card__title">
                            <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>"><?php echo esc_html( $tr['title'] ); ?></a>
                        </h3>
                        <div class="tour-card__footer">
                            <div class="tour-card__price">
                                <span><?php esc_html_e( 'From', 'bti-travel' ); ?></span>
                                <strong>ISK <?php echo esc_html( $tr['price'] ); ?></strong>
                            </div>
                            <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="tour-card__btn"><?php esc_html_e( 'Book Now', 'bti-travel' ); ?></a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="trust-badges">
                <div class="badge-item"><?php esc_html_e( 'Best Practice Guarantee', 'bti-travel' ); ?></div>
                <div class="badge-item"><?php esc_html_e( 'Easy Booking', 'bti-travel' ); ?></div>
                <div class="badge-item"><?php esc_html_e( 'Flexible Cancellation', 'bti-travel' ); ?></div>
            </div>
        </div>

    </div>
</section>

<!-- ============================================================
     GEMS OF ICELAND
     ============================================================ -->
<section class="section" style="padding-top:0; padding-bottom:5rem;" id="gems">
    <div class="container-xl">
        <div style="text-align:center; margin-bottom:2.25rem;">
            <h2 class="section-title"><?php esc_html_e( 'Gems of Iceland', 'bti-travel' ); ?></h2>
        </div>

        <?php
        $destinations = new WP_Query( [
            'post_type'      => 'destination',
            'posts_per_page' => 8,
            'post_status'    => 'publish',
        ] );
        ?>

        <div class="gems-gallery">
        <?php if ( $destinations->have_posts() ) : ?>
            <?php while ( $destinations->have_posts() ) : $destinations->the_post(); ?>
            <a href="<?php the_permalink(); ?>" class="gems-gallery__item js-reveal">
                <?php if ( has_post_thumbnail() ) : ?>
                    <img src="<?php the_post_thumbnail_url( 'bti-tile' ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                <?php else : ?>
                    <div class="placeholder" style="background:linear-gradient(135deg,#1a2a3a,#0a1a2a);"></div>
                <?php endif; ?>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>

        <?php else : ?>

            <?php
            $gems = [
                [ 'alt' => 'Northern Lights',  'bg' => 'linear-gradient(135deg,#0b1a3a,#0b2a1a)' ],
                [ 'alt' => 'Waterfall',        'bg' => 'linear-gradient(135deg,#3a4a2a,#2a3a0b)' ],
                [ 'alt' => 'Green landscape',  'bg' => 'linear-gradient(135deg,#1a3a2a,#0b2a4a)' ],
                [ 'alt' => 'Mountain road',    'bg' => 'linear-gradient(135deg,#4a3a2a,#3a2a1a)' ],
                [ 'alt' => 'Lava fields',      'bg' => 'linear-gradient(135deg,#2a1a3a,#1a0b2a)' ],
                [ 'alt' => 'Geysir',           'bg' => 'linear-gradient(135deg,#3a2a0b,#4a3a1a)' ],
                [ 'alt' => 'Glacier',          'bg' => 'linear-gradient(135deg,#0b2a3a,#1a4a5a)' ],
                [ 'alt' => 'Minibus tour',     'bg' => 'linear-gradient(135deg,#1a4a3a,#2a1a1a)' ],
            ];
            foreach ( $gems as $gem ) :
            ?>
            <div class="gems-gallery__item js-reveal">
                <div class="placeholder" style="background:<?php echo esc_attr( $gem['bg'] ); ?>;"></div>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     GOOD TO KNOW
     ============================================================ -->
<div class="good-to-know">
    <div class="good-to-know__inner">
        <div class="good-to-know__heading">
            <h2 class="section-title"><?php esc_html_e( 'Good to know', 'bti-travel' ); ?></h2>
        </div>
        <div class="good-to-know__items">
            <?php
            $img_uri    = get_template_directory_uri() . '/images';
            $know_items = [
                [
                    'title' => __( 'Local Expert Guides', 'bti-travel' ),
                    'text'  => __( 'Our Icelandic guides bring centuries of local knowledge to every tour — from volcanic geology to Norse folklore.', 'bti-travel' ),
                    'icon'  => $img_uri . '/icon-local-expert-guides.svg',
                ],
                [
                    'title' => __( 'Flexible Itineraries', 'bti-travel' ),
                    'text'  => __( 'We partner with trusted providers so you can travel with peace of mind, covered for any unexpected changes.', 'bti-travel' ),
                    'icon'  => $img_uri . '/icon-flexible-itineraries.svg',
                ],
                [
                    'title' => __( 'Luxury Vehicles', 'bti-travel' ),
                    'text'  => __( 'Travel in comfort in our well-maintained fleet of luxury vehicles perfectly suited for Iceland\'s terrain.', 'bti-travel' ),
                    'icon'  => $img_uri . '/icon-luxury-vehicles.svg',
                ],
                [
                    'title' => __( 'Free Pickup', 'bti-travel' ),
                    'text'  => __( 'Enjoy free door-to-door pickup from your Reykjavik accommodation on all selected tours.', 'bti-travel' ),
                    'icon'  => $img_uri . '/icon-free-pickup.svg',
                ],
                [
                    'title' => __( 'Baby Seats', 'bti-travel' ),
                    'text'  => __( 'Our vehicles are equipped with baby and child seats so the whole family can travel safely and comfortably.', 'bti-travel' ),
                    'icon'  => $img_uri . '/icon-baby-seats.svg',
                ],
                [
                    'title' => __( '24/7 Customer Service', 'bti-travel' ),
                    'text'  => __( 'Round-the-clock support before, during, and after your journey — we\'re always here for you.', 'bti-travel' ),
                    'icon'  => $img_uri . '/icon-customer-service.svg',
                ],
            ];
            foreach ( $know_items as $item ) :
            ?>
            <div class="good-to-know__item js-reveal">
                <div class="item-image">
                    <img src="<?php echo esc_url( $item['icon'] ); ?>"
                         alt="<?php echo esc_attr( $item['title'] ); ?>"
                         width="56" height="56" loading="lazy">
                </div>
                <div class="item-body">
                    <div class="item-title"><?php echo esc_html( $item['title'] ); ?></div>
                    <p class="item-text"><?php echo esc_html( $item['text'] ); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ============================================================
     CUSTOMER REVIEWS
     ============================================================ -->
<div class="reviews-section">
    <div class="reviews-section__inner">

        <?php
        function bti_initials( $name ) {
            $parts = explode( ' ', trim( $name ) );
            $i = strtoupper( mb_substr( $parts[0], 0, 1 ) );
            if ( count( $parts ) > 1 ) { $i .= strtoupper( mb_substr( end( $parts ), 0, 1 ) ); }
            return $i;
        }
        function bti_avatar_bg( $name ) {
            $p = [ '#2E7D5B','#4285F4','#E67E22','#8E44AD','#C0392B','#16A085','#2980B9','#D35400' ];
            return $p[ abs( crc32( $name ) ) % count( $p ) ];
        }

        $ta_reviews = [
            [
                'name'     => 'Kim F',
                'location' => 'United States',
                'stars'    => 5,
                'title'    => 'Great tour that I would do again!',
                'text'     => 'The South Coast tour with Back to Iceland is one I would do again. Anton was a great tour guide, providing us with information about Iceland and stories that made the day educational and fun! Four waterfalls, Black Sand Beach and a Glacier top the list of sites you will see.',
            ],
            [
                'name'     => 'Anna-Klara',
                'location' => 'Stockholm, Sweden',
                'stars'    => 5,
                'title'    => 'Personal and flexible tour provider!',
                'text'     => 'We booked both transfer from the airport and a tour with Back to Iceland travel. The company was very flexible and helped us arrange both our transfer and tour in the best way. We got to tailor the tour to our wishes without any extra cost and were never rushed.',
            ],
            [
                'name'     => 'Clive M',
                'location' => 'London, United Kingdom',
                'stars'    => 5,
                'title'    => 'Golden Circle Tour in the Snow!',
                'text'     => 'Our driver Anton entertained us with both factual and humorous anecdotes throughout the day. I must commend him for his bright outlook despite some truly challenging driving conditions and his consideration for our safety. I would certainly recommend him and the company.',
            ],
            [
                'name'     => 'Michelle M',
                'location' => 'Sydney, Australia',
                'stars'    => 5,
                'title'    => 'Excellent service for large family!',
                'text'     => 'We used BTI travel for airport transfers for a large family and found them to be very flexible, great communicators and provide excellent service. When plans changed due to seismic activity at the Blue Lagoon, they sorted an alternative immediately. Felt like we had our own personal limo driver.',
            ],
        ];

        $google_reviews = [
            [
                'name'     => 'Kevin B',
                'location' => 'Milford, Ohio',
                'stars'    => 5,
                'title'    => 'Definitely Use Back to Iceland!',
                'text'     => 'We used Back to Iceland for three private tours and highly recommend them! Anton is personable, punctual, knowledgeable and it is obvious that he loves Iceland and sharing it with visitors. You will want to go Back to Iceland again after having Anton show you around.',
            ],
            [
                'name'     => 'Mary A',
                'location' => 'Lakeville, Minnesota',
                'stars'    => 5,
                'title'    => 'Awesome airport transfer service!',
                'text'     => 'We wholeheartedly recommend Back to Iceland\'s airport transfer service. The instructions were clear and our driver was easy to spot when we arrived. We had a delightful drive to our hotel filled with many interesting facts on the sites we drove by. Well done!',
            ],
            [
                'name'     => 'Bob W',
                'location' => 'United States',
                'stars'    => 5,
                'title'    => 'Glorious Scenery, Amazing Experiences!',
                'text'     => 'We had high expectations when we booked the Private South Coast & Jokulsarlon Glacier Tour and we were not disappointed! Our guide Anton shared an interesting array of facts throughout our journey. We never felt rushed. Highly recommended!',
            ],
        ];
        ?>

        <!-- TripAdvisor Reviews -->
        <div class="reviews-platform">
            <div class="reviews-platform__header">
                <div class="reviews-section__ta-badge">
                    <div class="ta-owl">TA</div>
                    <div class="ta-info">
                        <div class="ta-rating">4.5</div>
                        <div class="ta-stars">●●●●◐</div>
                        <div class="ta-label"><?php esc_html_e( "Travellers' Reviews", 'bti-travel' ); ?></div>
                    </div>
                </div>
                <a href="https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html"
                   class="view-all-link" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e( 'Read all reviews', 'bti-travel' ); ?>
                </a>
            </div>
            <div class="reviews-section__grid">
                <?php foreach ( $ta_reviews as $r ) : ?>
                <div class="reviews-section__card js-reveal">
                    <div class="reviewer">
                        <div class="avatar-initials" style="background:<?php echo esc_attr( bti_avatar_bg( $r['name'] ) ); ?>">
                            <?php echo esc_html( bti_initials( $r['name'] ) ); ?>
                        </div>
                        <div>
                            <div class="name"><?php echo esc_html( $r['name'] ); ?></div>
                            <div class="location"><?php echo esc_html( $r['location'] ); ?></div>
                        </div>
                    </div>
                    <div class="rev-stars"><?php echo str_repeat( '★', (int) $r['stars'] ); ?></div>
                    <div class="rev-title"><?php echo esc_html( $r['title'] ); ?></div>
                    <p class="rev-text"><?php echo esc_html( $r['text'] ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Google Reviews -->
        <div class="reviews-platform">
            <div class="reviews-platform__header">
                <div class="reviews-section__google-badge">
                    <div class="g-circle">G</div>
                    <div class="g-info">
                        <div class="g-rating">5.0</div>
                        <div class="g-stars">★★★★★</div>
                        <div class="g-label"><?php esc_html_e( 'Google Reviews', 'bti-travel' ); ?></div>
                    </div>
                </div>
                <a href="#" class="view-all-link">
                    <?php esc_html_e( 'Read all reviews', 'bti-travel' ); ?>
                </a>
            </div>
            <div class="reviews-section__grid reviews-section__grid--3col">
                <?php foreach ( $google_reviews as $r ) : ?>
                <div class="reviews-section__card js-reveal">
                    <div class="reviewer">
                        <div class="avatar-initials" style="background:<?php echo esc_attr( bti_avatar_bg( $r['name'] ) ); ?>">
                            <?php echo esc_html( bti_initials( $r['name'] ) ); ?>
                        </div>
                        <div>
                            <div class="name"><?php echo esc_html( $r['name'] ); ?></div>
                            <div class="location"><?php echo esc_html( $r['location'] ); ?></div>
                        </div>
                    </div>
                    <div class="rev-stars"><?php echo str_repeat( '★', (int) $r['stars'] ); ?></div>
                    <div class="rev-title"><?php echo esc_html( $r['title'] ); ?></div>
                    <p class="rev-text"><?php echo esc_html( $r['text'] ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

<button id="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'bti-travel' ); ?>">&#8593;</button>

<?php get_footer(); ?>
