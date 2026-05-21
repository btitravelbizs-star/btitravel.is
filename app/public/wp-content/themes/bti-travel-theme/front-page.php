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
$img        = get_template_directory_uri() . '/images';

$slides = [
    [
        'video'    => $videos_uri . '/home-hero-private-tours.mp4',
        'title'    => __( 'Private Experiences', 'bti-travel' ),
        'desc'     => __( 'Travel on your own schedule in premium comfort with our expert local driver-guides, off-the-shelf gems or fully custom itineraries that bring you Back To Iceland.', 'bti-travel' ),
        'cta_text' => __( 'Explore Private Tours', 'bti-travel' ),
        'cta_href' => home_url( '/private-tours' ),
    ],
    [
        'video'    => $videos_uri . '/hero-mini-bus-day-tours.mp4',
        'title'    => __( 'Mini Bus Day Tours', 'bti-travel' ),
        'desc'     => __( 'Experience Iceland\'s magic on comfortable, clean, and safe minibus day tours operated by our trusted local partners. Discover hidden gems and iconic landscapes with ease.', 'bti-travel' ),
        'cta_text' => __( 'Explore Mini Bus Day Tours', 'bti-travel' ),
        'cta_href' => home_url( '/mini-bus-day-tours' ),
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
        'title'    => __( 'Private Airport Transfer', 'bti-travel' ),
        'desc'     => __( 'Start your Iceland adventure the right way with a private airport transfer to your accommodation in Reykjavik. Reliable, comfortable, and personal.', 'bti-travel' ),
        'cta_text' => __( 'Explore Private Airport Transfer', 'bti-travel' ),
        'cta_href' => home_url( '/private-airport-transfer' ),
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
            <div class="hero-slide__contents hero-slide__contents-front container-fluid text-center">
                <div class="row">
                    <div class="col-12">
                        <!-- Top: DISCOVER ICELAND + subtitle -->
                        <div class="hero-slide__top mt-5 mt-xxl-0 pt-5 pt-xxl-0 <?php echo $i > 0 ? ' hero-slide__top--visible' : ''; ?>">
                            <h1 class="hero-slide__discover m-0 px-0 mt-xl-5 pt-xxl-5"><?php esc_html_e( 'Discover Iceland', 'bti-travel' ); ?></h1>
                            <p class="hero-slide__sub pt-3 pt-xxl-4"><?php esc_html_e( 'All adventures departing from', 'bti-travel' ); ?> <i class="bi bi-geo"></i> <?php esc_html_e( 'Reykjavik to the most beautiful places in Iceland', 'bti-travel' ); ?></p>
                        </div>
                        <div class="hero-slide__social mx-auto pt-4 <?php echo $i > 0 ? ' hero-slide__social--visible' : ''; ?>" aria-label="<?php esc_attr_e( 'Follow us on social media', 'bti-travel' ); ?>">
                            <a href="https://www.facebook.com/BacktoIcelandtravel/" target="_blank" rel="noopener" aria-label="Facebook">
                                <img src="<?php echo esc_url( "$img/header-icon-facebook.svg" ); ?>" alt="Facebook" width="24" height="24" loading="lazy" decoding="async">
                            </a>
                            <a href="https://www.instagram.com/backtoiceland/" target="_blank" rel="noopener" aria-label="Instagram">
                                <img src="<?php echo esc_url( "$img/footer-icon-intragram.svg" ); ?>" alt="Instagram" width="24" height="24" loading="lazy" decoding="async">
                            </a>
                            <a href="https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html" target="_blank" rel="noopener" aria-label="TripAdvisor">
                                <img src="<?php echo esc_url( "$img/header-icon-tripadvisory.svg" ); ?>" alt="TripAdvisor" width="36" height="24" loading="lazy" decoding="async">
                            </a>
                            <a href="mailto:info@btitravel.is" aria-label="Email">
                                <img src="<?php echo esc_url( "$img/header-icon-email.svg" ); ?>" alt="Email" width="24" height="24" loading="lazy" decoding="async">
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Bottom bar -->
                <div class="hero-slide__bottom row align-items-end mb-3 mb-xl-0 mb-xxl-5 py-5 px-3 p-xl-5">
                
                    <!-- Left: slide-specific content -->
                    <div class="hero-slide__left col-12 col-lg-6 pt-0 px-0 pb-3 ps-xxl-5 pb-xxl-0 text-start text-lg-left">
                        <h2 class="hero-slide__title hero-slide__home-title pb-xxl-3 pb-2 m-0"><?php echo esc_html( $slide['title'] ); ?></h2>
                        <p class="hero-slide__desc pb-xxl-4"><?php echo esc_html( $slide['desc'] ); ?></p>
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
                    <div class="hero-slide__right col-12 col-lg-6 p-0 pe-xxl-5 text-end text-lg-right">
                        <?php $img_uri = get_template_directory_uri() . '/images'; ?>

                        <!-- Card 1: Tripadvisor Travelers' Choice -->
                        <div class="hbadge hbadge--ta">
                            <div class="hbadge__logo">
                                <img src="<?php echo esc_url( "$img_uri/travellerchoice-white-mini.svg" ); ?>"
                                    alt="Tripadvisor" loading="lazy">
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
                                    class="hbadge__branch" alt="" aria-hidden="true" loading="lazy">
                                <span class="hbadge__score">4.9</span>
                                <img src="<?php echo esc_url( "$img_uri/review-branch-left.svg" ); ?>"
                                    class="hbadge__branch" alt="" aria-hidden="true" loading="lazy">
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
                                        for ( $s = 0; $s < 4; $s++ ):
                                        ?>
                                        <img src="<?php echo $star_fill; ?>" alt="" width="22" height="22" aria-hidden="true" loading="lazy" decoding="async">
                                        <?php endfor; ?>
                                        <img src="<?php echo $star_half; ?>" alt="" width="22" height="22" aria-hidden="true" loading="lazy" decoding="async">
                                    </div>
                                </div>
                                <!-- Row 2: label -->
                                <span class="hbadge__label"><?php esc_html_e( "Iceland's Top-rated Experience Provider", 'bti-travel' ); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hero-slide__right col-12 col-lg-6 mb-2 mb-xl-0 p-0 pe-xxl-5 text-end text-lg-right hbadge-mobile-only">
                        <?php $img_uri = get_template_directory_uri() . '/images'; ?>

                        <!-- Card 1: Tripadvisor Travelers' Choice -->
                        <div class="hbadge hbadge--ta">
                            <div class="hbadge__logo">
                                <img src="<?php echo esc_url( "$img_uri/travellerchoice-white-mini.svg" ); ?>"
                                    alt="Tripadvisor" loading="lazy">
                            </div>
                            <div class="hbadge__text text-start">
                                <span class="hbadge__title"><?php esc_html_e( "Tripadvisor Travelers' Choice 2025", 'bti-travel' ); ?></span>
                            </div>
                        </div>

                        <!-- Card 2: Rating -->
                        <div class="hbadge hbadge--rating">
                            <!-- Score + laurel branches -->
                            <div class="hbadge__score-wrap">
                                <img src="<?php echo esc_url( "$img_uri/review-branch-right.svg" ); ?>"
                                    class="hbadge__branch2" alt="" aria-hidden="true" loading="lazy">
                                <span class="hbadge__score2">4.9</span>
                                <img src="<?php echo esc_url( "$img_uri/review-branch-left.svg" ); ?>"
                                    class="hbadge__branch2" alt="" aria-hidden="true" loading="lazy">
                            </div>
                            <!-- Review block -->
                            <div class="hbadge__review">
                                <span class="hbadge__count">1,000+ Top-rated Experience</span>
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
<section class="puffin-section py-3 py-xl-0">

    <!-- ① Action row -->
    <div class="puffin-section__action p-4 mx-0 my-0 mt-xl-5 mb-xl-0 mx-xl-0 mx-xxl-5 p-xl-5 js-reveal">
        <h2 class="puffin-section__headline">
            <?php esc_html_e( 'YOUR JOURNEY', 'bti-travel' ); ?><br>
            <?php esc_html_e( 'OUR EXPERTISE', 'bti-travel' ); ?>
        </h2>
        <a href="<?php echo esc_url( home_url( '/about-us' ) ); ?>" class="puffin-section__cta">
            <div class="puffin-section__cta-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M1.5 12C1.5 11.8011 1.57902 11.6103 1.71967 11.4697C1.86032 11.329 2.05109 11.25 2.25 11.25H19.9395L15.219 6.53003C15.0782 6.38921 14.9991 6.1982 14.9991 5.99903C14.9991 5.79987 15.0782 5.60886 15.219 5.46803C15.3598 5.3272 15.5508 5.24808 15.75 5.24808C15.9492 5.24808 16.1402 5.3272 16.281 5.46803L22.281 11.468C22.3508 11.5376 22.4063 11.6204 22.4441 11.7115C22.4819 11.8026 22.5013 11.9003 22.5013 11.999C22.5013 12.0977 22.4819 12.1954 22.4441 12.2865C22.4063 12.3776 22.3508 12.4604 22.281 12.53L16.281 18.53C16.1402 18.6708 15.9492 18.7499 15.75 18.7499C15.5508 18.7499 15.3598 18.6708 15.219 18.53C15.0782 18.3892 14.9991 18.1982 14.9991 17.999C14.9991 17.7998 15.0782 17.6088 15.219 17.468L19.9395 12.75H2.25C2.05109 12.75 1.86032 12.671 1.71967 12.5303C1.57902 12.3897 1.5 12 1.5 12Z" fill="#228257"/>
                </svg>
            </div>
            <div class="puffin-section__cta-text">
                <span class="puffin-section__cta-read"><?php esc_html_e( 'Read More', 'bti-travel' ); ?></span>
                <span class="puffin-section__cta-about"><?php esc_html_e( 'About Us', 'bti-travel' ); ?></span>
            </div>
        </a>
    </div>

    <!-- ② Slide Gallery (full-bleed, horizontal scroll) -->
    <div class="puffin-section__gallery my-xl-5 js-reveal">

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
                                <img src="<?php echo esc_url( "$img_uri/bi-star-fill.svg" ); ?>" alt="" width="16" height="16" loading="lazy" decoding="async">
                                <?php endfor; ?>
                                <img src="<?php echo esc_url( "$img_uri/bi-star-half.svg" ); ?>" alt="" width="16" height="16" loading="lazy" decoding="async">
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
    <div class="puffin-section__bottom js-reveal p-4 mb-xl-5 mx-xxl-5 p-xl-5">
        <div class="puffin-section__desc-group">
            <p class="puffin-section__desc pb-xxl-4">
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
                <a href="https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html"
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
<?php get_template_part( 'template-parts/sections/home-bestsellers', null, [
    'list_option'   => 'bti_bokun_list_private_tours_bestsellers',
    'section_id'    => 'private-tours',
    'limit'         => 3,
    'heading_top'   => __( 'Our Bestsellers', 'bti-travel' ),
    'heading_main'  => __( 'Private Tours', 'bti-travel' ),
    'description'   => [
        __( 'Private Tours and Custom Experiences are our expertise. Our team handles every detail and can assist with any additional requirements or add-ons you may need.', 'bti-travel' ),
        __( 'We can arrange transportation and provide expert advice to help you create your perfect adventure! Check out our bestsellers here! All of our private and custom experiences are operated in late-model premium vehicles.', 'bti-travel' ),
    ],
    'view_all_url'  => home_url( '/private-tours' ),
    'view_all_text' => __( 'View all tours', 'bti-travel' ),
    'tagline_top'   => __( 'Private Experiences.', 'bti-travel' ),
    'tagline_bot'   => __( 'Lasting Impressions.', 'bti-travel' ),
] ); ?>

<!-- ============================================================
     OUR BESTSELLERS MINI BUS DAY TOURS
     ============================================================ -->
<?php get_template_part( 'template-parts/sections/home-bestsellers', null, [
    'list_option'   => 'bti_bokun_list_minibus_bestsellers',
    'section_id'    => 'minibus-bestsellers',
    'limit'         => 3,
    'heading_top'   => __( 'Signature Minibus', 'bti-travel' ),
    'heading_main'  => __( 'Day Tours', 'bti-travel' ),
    'description'   => [
        __( 'Our Mini Bus Day Tours are operated by our carefully selected and trusted local partners, who meet the same high standards of safety, reliability, and service that we value.', 'bti-travel' ),
        __( 'Travel in small groups in comfortable, door-to-door vehicles for a relaxed, intimate journey to Iceland\'s most iconic landscapes and hidden gems.', 'bti-travel' ),
    ],
    'view_all_url'  => home_url( '/mini-bus-day-tours' ),
    'view_all_text' => __( 'View all day tours', 'bti-travel' ),
    'tagline_top'   => __( 'Small Groups.', 'bti-travel' ),
    'tagline_bot'   => __( 'Iconic Views.', 'bti-travel' ),
] ); ?>

<!-- ============================================================
     OUR BESTSELLERS PRIVATE AIRPORT TRANSFER
     ============================================================ -->
<?php get_template_part( 'template-parts/sections/home-bestsellers', null, [
    'list_option'   => 'bti_bokun_list_airport_transfer_bestsellers',
    'section_id'    => 'airport-transfer-bestsellers',
    'limit'         => 3,
    'heading_top'   => __( 'Private Airport', 'bti-travel' ),
    'heading_main'  => __( 'Transfer', 'bti-travel' ),
    'description'   => [
        __( 'Start your Iceland adventure the right way with a private airport transfer between Keflavík Airport, Reykjavík, and the Blue Lagoon.', 'bti-travel' ),
        __( 'Our transfers are punctual, safe, and reliably operated by professional drivers in well-maintained, comfortable vehicles for families and groups of all sizes.', 'bti-travel' ),
    ],
    'view_all_url'  => home_url( '/private-airport-transfer' ),
    'view_all_text' => __( 'View all transfers', 'bti-travel' ),
    'tagline_top'   => __( 'Arrive Smoothly.', 'bti-travel' ),
    'tagline_bot'   => __( 'Depart Effortlessly.', 'bti-travel' ),
] ); ?>


<!-- ============================================================
     GEMS OF ICELAND
     ============================================================ -->
<section class="gems-section py-2 p-xl-0 p-xxl-5" id="gems">
    <div class="container-fluid p-4 p-xl-5">

        <div class="gems-section__header pb-4 pb-xl-5">
            <h2 class="headline"><?php esc_html_e( 'Gems of Iceland', 'bti-travel' ); ?></h2>
        </div>

        <?php
        global $wpdb;

        $grid_count = 8; // photos visible in the grid

        // Pull all attachment IDs from the "Gems of Iceland" FileBird folder (ID = 2)
        $image_ids = $wpdb->get_col( $wpdb->prepare(
            "SELECT af.attachment_id
             FROM {$wpdb->prefix}fbv_attachment_folder af
             INNER JOIN {$wpdb->posts} p ON p.ID = af.attachment_id
             WHERE af.folder_id = %d
               AND p.post_status   = 'inherit'
               AND p.post_type     = 'attachment'
               AND p.post_mime_type LIKE 'image%%'",
            2
        ) );

        if ( ! empty( $image_ids ) ) {
            shuffle( $image_ids ); // randomise each page load

            // Build full image list for the lightbox
            $all_images = [];
            foreach ( $image_ids as $img_id ) {
                $src = wp_get_attachment_image_url( $img_id, 'full' );
                if ( ! $src ) continue;
                $all_images[] = [
                    'src'   => $src,
                    'thumb' => wp_get_attachment_image_url( $img_id, 'bti-card' ) ?: $src,
                    'alt'   => get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: get_the_title( $img_id ),
                ];
            }

            $grid_ids  = array_slice( $image_ids, 0, $grid_count );
            $remaining = max( 0, count( $all_images ) - $grid_count );
            // Mobile shows 6 tiles (3x2). When the desktop grid is full (8 tiles),
            // the 2 hidden tiles join `$remaining`, so the 6th tile shows +(N+2).
            $mobile_more = ( count( $grid_ids ) >= 8 ) ? ( $remaining + 2 ) : 0;
        }
        ?>

        <?php if ( ! empty( $all_images ) ) : ?>

        <!-- ── Lightbox modal ─────────────────────────────────── -->
        <div id="gems-lightbox" class="gems-lightbox" aria-hidden="true" role="dialog" aria-modal="true"
             aria-label="<?php esc_attr_e( 'Photo Gallery', 'bti-travel' ); ?>">

            <button class="gems-lightbox__close" aria-label="<?php esc_attr_e( 'Close gallery', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708z"/>
                </svg>
            </button>

            <div class="gems-lightbox__body">
                <button class="gems-lightbox__nav gems-lightbox__prev" aria-label="<?php esc_attr_e( 'Previous image', 'bti-travel' ); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                        <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                    </svg>
                </button>

                <div class="gems-lightbox__stage">
                    <img src="" alt="" class="gems-lightbox__img" />
                    <div class="gems-lightbox__counter"></div>
                </div>

                <button class="gems-lightbox__nav gems-lightbox__next" aria-label="<?php esc_attr_e( 'Next image', 'bti-travel' ); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                    </svg>
                </button>
            </div>

            <div class="gems-lightbox__thumbs-wrap">
                <div class="gems-lightbox__thumbs">
                    <?php foreach ( $all_images as $i => $lbimg ) : ?>
                    <button class="gems-lightbox__thumb" data-index="<?php echo $i; ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'View image %d of %d', 'bti-travel' ), $i + 1, count( $all_images ) ) ); ?>">
                        <img src="<?php echo esc_url( $lbimg['thumb'] ); ?>" alt="" loading="lazy" />
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="gems-lightbox__backdrop" id="gems-lightbox-backdrop" aria-hidden="true"></div>

        <!-- Image data for JS lightbox -->
        <script>window.gemsGalleryImages=<?php echo wp_json_encode( array_values( $all_images ) ); ?>;</script>

        <!-- ── Gallery grid (8 items, last shows +N) ────────────── -->
        <div class="gems-gallery" data-gallery="gems"
             <?php if ( ! empty( $mobile_more ) ) : ?>style="--mobile-more: '+<?php echo (int) $mobile_more; ?>';"<?php endif; ?>>
            <?php foreach ( $grid_ids as $i => $img_id ) :
                $thumb_src = wp_get_attachment_image_url( $img_id, 'bti-card' );
                if ( ! $thumb_src ) continue;
                $alt       = get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: get_the_title( $img_id );
                $is_last   = ( $i === $grid_count - 1 ) && $remaining > 0;
            ?>
            <button class="gems-gallery__item js-reveal<?php echo $is_last ? ' gems-gallery__item--more' : ''; ?>"
                    data-lightbox="gems"
                    data-index="<?php echo $i; ?>"
                    aria-label="<?php echo $is_last
                        ? esc_attr( sprintf( __( 'View all %d photos', 'bti-travel' ), count( $all_images ) ) )
                        : esc_attr( sprintf( __( 'Open %s in gallery', 'bti-travel' ), $alt ) ); ?>">
                <img src="<?php echo esc_url( $thumb_src ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" />
                <?php if ( $is_last ) : ?>
                <span class="gems-gallery__more-overlay" aria-hidden="true">
                    +<?php echo $remaining; ?>
                </span>
                <?php endif; ?>
            </button>
            <?php endforeach; ?>
        </div>

        <?php else : ?>

        <!-- Fallback placeholders -->
        <div class="gems-gallery">
            <?php for ( $i = 0; $i < 8; $i++ ) : ?>
            <div class="gems-gallery__item js-reveal">
                <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a2a3a,#0a1a2a);"></div>
            </div>
            <?php endfor; ?>
        </div>

        <?php endif; ?>

    </div>
</section>

<!-- ============================================================
     GOOD TO KNOW
     ============================================================ -->
<section class="good-to-know good-to-know--home py-2 p-xl-0 p-xxl-5" id="good-to-know" aria-label="<?php esc_attr_e( 'Good to Know', 'bti-travel' ); ?>">

    <!-- Video background -->
    <video class="good-to-know__video" autoplay muted loop playsinline preload="none"
           aria-hidden="true">
        <source src="<?php echo esc_url( get_template_directory_uri() . '/videos/good-to-know-vid-bg.mp4' ); ?>" type="video/mp4">
    </video>
    <div class="good-to-know__overlay" aria-hidden="true"></div>

    <div class="good-to-know__inner p-4 p-xl-5">

        <h2 class="headline headline--light good-to-know__heading pb-4 pb-xl-5 js-reveal">
            <?php esc_html_e( 'Good to Know', 'bti-travel' ); ?>
        </h2>

        <div class="good-to-know__items">
            <?php
            $gti_uri    = get_template_directory_uri() . '/images/good-to-know';
            $know_items = [
                [
                    'title' => __( 'Local Expert Guides', 'bti-travel' ),
                    'text'  => __( 'Our driver-guides are locals — passionate, knowledgeable, and ready to share hidden gems and stories that make Iceland unforgettable.', 'bti-travel' ),
                    'img'   => $gti_uri . '/local-expert-guides.jpg',
                ],
                [
                    'title' => __( 'Flexible Itineraries', 'bti-travel' ),
                    'text'  => __( 'Want to stop at a waterfall or take a few extra minutes at a scenic viewpoint? We\'re flexible and ready to adapt the tour to your pace and interests.', 'bti-travel' ),
                    'img'   => $gti_uri . '/flexible-itineraries.jpg',
                ],
                [
                    'title' => __( 'Luxury Vehicles', 'bti-travel' ),
                    'text'  => __( 'Travel in style and comfort in our fleet: Mercedes V-Class, Mercedes Sprinter (up to 18 seats), or rugged 4×4s like the Land Rover Defender or Chevrolet Suburban.', 'bti-travel' ),
                    'img'   => $gti_uri . '/luxury-vehicles.jpg',
                ],
                [
                    'title' => __( 'Free Pickup', 'bti-travel' ),
                    'text'  => __( 'Free pickup/drop off service is in the capital area of Reykjavik. Note: some accommodation is in a bus-free zone that requires guests to wait at a designated Bus Stop.', 'bti-travel' ),
                    'img'   => $gti_uri . '/free-pickup.jpg',
                ],
                [
                    'title' => __( 'Baby Seats', 'bti-travel' ),
                    'text'  => sprintf(
                        /* translators: %s is the contact email link */
                        __( 'Baby seats or booster seats provided for free. Please contact us: %s', 'bti-travel' ),
                        '<a href="mailto:info@btitravel.is">info@btitravel.is</a>'
                    ),
                    'img'   => $gti_uri . '/baby-seats.jpg',
                ],
                [
                    'title' => __( '24/7 Customer Service', 'bti-travel' ),
                    'text'  => __( 'Our customer service team is available 24/7 to assist you!', 'bti-travel' ),
                    'img'   => $gti_uri . '/customer-service.jpg',
                ],
            ];
            foreach ( $know_items as $item ) :
            ?>
            <div class="good-to-know__item js-reveal">
                <div class="gk-card__img">
                    <img src="<?php echo esc_url( bti_webp_url( $item['img'] ) ); ?>"
                         alt="<?php echo esc_attr( $item['title'] ); ?>"
                         loading="lazy" decoding="async">
                </div>
                <div class="gk-card__body">
                    <h3 class="gk-card__title mt-3 mx-0 mb-0 mt-xl-1 mt-xxl-2"><?php echo esc_html( $item['title'] ); ?></h3>
                    <p class="gk-card__text"><?php echo wp_kses( $item['text'], [ 'a' => [ 'href' => [], 'class' => [], 'aria-label' => [] ] ] ); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ============================================================
     CUSTOMER REVIEWS
     ============================================================ -->
<section class="reviews-section" id="reviews" aria-label="<?php esc_attr_e( 'Customer Reviews', 'bti-travel' ); ?>">
    <div class="reviews-section__inner">

        <!-- Header -->
        <div class="reviews-section__head pb-0 pb-md-3 js-reveal">
            <h2 class="headline"><?php esc_html_e( 'What Our Customers Say', 'bti-travel' ); ?></h2>

            <!-- Platform logos row -->
            <?php $rev_img = get_template_directory_uri() . '/images/customer-reviews'; ?>
            <div class="reviews-section__platforms">
                
                <img src="<?php echo esc_url( $rev_img . '/tripadvisor-wordmark.svg' ); ?>"
                     alt="Tripadvisor" height="32" loading="lazy">
                
                <img src="<?php echo esc_url( $rev_img . '/google-reviews-logo.svg' ); ?>"
                     alt="Google Reviews" height="32" loading="lazy">
            </div>

            <p class="reviews-section__sub">
                <?php esc_html_e( 'Over thousands of 5-star reviews on Tripadvisor and Google Reviews', 'bti-travel' ); ?>
            </p>
        </div>

        <?php
        if ( ! function_exists( 'bti_initials' ) ) {
            function bti_initials( $name ) {
                $parts = explode( ' ', trim( $name ) );
                $i = strtoupper( mb_substr( $parts[0], 0, 1 ) );
                if ( count( $parts ) > 1 ) { $i .= strtoupper( mb_substr( end( $parts ), 0, 1 ) ); }
                return $i;
            }
        }
        if ( ! function_exists( 'bti_avatar_bg' ) ) {
            function bti_avatar_bg( $name ) {
                $p = [ '#2E7D5B','#4285F4','#E67E22','#8E44AD','#C0392B','#16A085','#2980B9','#D35400' ];
                return $p[ abs( crc32( $name ) ) % count( $p ) ];
            }
        }

        // All reviews combined — Google + TripAdvisor interleaved
        $all_reviews = [
            [
                'platform' => 'google',
                'name'     => 'Shreya J. Kumar',
                'stars'    => 5,
                'text'     => 'We had an amazing 2-day private tour of the South Coast and Golden Circle with Otto and Robert! They ensured we had the best memories and a comfortable, flexible experience. Highly recommended! We will be traveling with Back to Iceland Travel again.',
                'avatar'   => $rev_img . '/avatar-ShreyaJkumar.svg',
                'ago'      => 'a week ago',
            ],
            [
                'platform' => 'google',
                'name'     => 'Aman Kapoor',
                'stars'    => 5,
                'text'     => 'Had an amazing experience with Back to Travel Iceland — everything was smooth, well organised, and the whole journey felt effortless. Truly helped make Iceland an unforgettable trip.',
                'avatar'   => $rev_img . '/avatar-AmanKapoor.svg',
                'ago'      => 'a week ago',
            ],
            [
                'platform' => 'google',
                'name'     => 'Nithi Prem',
                'stars'    => 5,
                'text'     => 'Our group of ten enjoyed a six-day tour with Back To Iceland Travel. Robert and Bianca were efficient and accommodating, arranging comfortable transport and memorable tours. Despite missing the Northern Lights, we loved the black sand beaches, volcanic craters, ice caving, whale watching, and glaciers.',
                'avatar'   => $rev_img . '/avatar-NithiPrem.svg',
                'ago'      => 'Edited a week ago',
            ],
            [
                'platform' => 'google',
                'name'     => 'Jennifer Koop-Olsta',
                'stars'    => 5,
                'text'     => 'Back to Iceland was recommended to me by a friend who had used the team for her trip to Iceland. The recommendation was spot on. I thought I knew what we wanted to do but Aleks tweaked my plans with her suggestions to make it so much better. We were even able to do a last minute addition of the Ring Road.',
                'avatar'   => $rev_img . '/avatar-JenniferKoopOlsta.svg',
                'ago'      => '6 days ago',
            ],
            [
                'platform' => 'tripadvisor',
                'name'     => 'Michelle M',
                'stars'    => 5,
                'text'     => 'We used BTI travel for airport transfers for a large family and found them to be very flexible, great communicators and provide excellent service. When plans changed due to seismic activity at the Blue Lagoon, they sorted an alternative immediately. Felt like we had our own personal limo driver.',
                'avatar'   => null,
                'ago'      => 'Jan 2025',
            ],
            [
                'platform' => 'google',
                'name'     => 'Aliza C',
                'stars'    => 5,
                'text'     => 'This was indeed a very memorable, unique and special trip. I enjoyed every stop and I can\'t wait to return with my husband so that he can experience it as well. My guide Antoine was very knowledgeable (I learnt quite a bit from him) kind and patient. Trail Park - Was sooo interesting!',
                'avatar'   => $rev_img . '/avatar-AlizaC.svg',
                'ago'      => 'Jul 2024',
            ],
            [
                'platform' => 'tripadvisor',
                'name'     => 'Clive M',
                'stars'    => 5,
                'text'     => 'Our driver Anton entertained us with both factual and humorous anecdotes throughout the day. I must commend him for his bright outlook despite some truly challenging driving conditions and his consideration for our safety. I would certainly recommend him and the company.',
                'avatar'   => null,
                'ago'      => 'Mar 2025',
            ],
            [
                'platform' => 'google',
                'name'     => 'Krista G',
                'stars'    => 5,
                'text'     => 'We booked a private tour to the South Coast with Back to Iceland and weren\'t disappointed. Anton our guide picked us up at our hotel in a minibus so we had plenty of space for the four of us. We visited all the places on the itinerary and more. Anton provided lots of information as we were driving about.',
                'avatar'   => $rev_img . '/avatar-KristaG.svg',
                'ago'      => 'Feb 2025',
            ],
            [
                'platform' => 'tripadvisor',
                'name'     => 'Matteo P',
                'stars'    => 5,
                'text'     => 'The tour with Anton was exceptional! The comfortable vehicle made the journey enjoyable. We explored wonderful places, with Anton providing detailed explanations. The itinerary included a mural explaining Iceland\'s geography, a volcano, a tomato greenhouse, the Godafoss waterfall, a geyser, and a golden waterfall.',
                'avatar'   => $rev_img . '/avatar-MatteoP.svg',
                'ago'      => 'Jan 2025',
            ],
            [
                'platform' => 'tripadvisor',
                'name'     => 'BoardingPass747589',
                'stars'    => 5,
                'text'     => 'Our tour with Anton was incredible! The vehicle was comfortable, and Anton\'s detailed explanations brought each location to life. From the tectonic plate mural to the Godafoss waterfall, every stop was memorable. Highly recommend this tour for a truly informative experience!',
                'avatar'   => $rev_img . '/avatar-BoardingPass747589.svg',
                'ago'      => 'Dec 2024',
            ],
            [
                'platform' => 'tripadvisor',
                'name'     => 'Anna-Klara',
                'stars'    => 5,
                'text'     => 'We booked both transfer from the airport and a tour with Back to Iceland travel. The company was very flexible and helped us arrange both our transfer and tour in the best way. We got to tailor the tour to our wishes without any extra cost and were never rushed.',
                'avatar'   => null,
                'ago'      => 'Dec 2024',
            ],
        ];

        // Prepend a null entry so index 0 = empty spacer, index 1 = first real review
        array_unshift( $all_reviews, null );
        ?>

        <!-- ── Unified review strip ──────────────────────────── -->
        <div class="reviews-carousel py-5 js-reveal" id="reviews-carousel">
            <div class="reviews-carousel__track js-rev-strip" id="rev-track">
                <?php foreach ( $all_reviews as $i => $r ) :
                    if ( $i > 0 ) {
                        $badge_src  = $r['platform'] === 'google'
                            ? $rev_img . '/review-platform-badge-google.svg'
                            : $rev_img . '/review-platform-badge-tripadvisor.svg';
                        $star_color = $r['platform'] === 'google' ? '#FBBC05' : '#00AA6C';
                    }
                ?>
                <div class="rev-card<?php echo $i === 0 ? ' rev-card__empty' : ''; ?>" data-index="<?php echo $i; ?>">
                <?php if ( $i === 0 ) : ?></div><?php continue; endif; ?>
                    <!-- Stars row -->
                    <div class="rev-card__stars" aria-label="<?php echo esc_attr( $r['stars'] . ' out of 5 stars' ); ?>">
                        <?php for ( $s = 0; $s < 5; $s++ ) : ?>
                        <svg viewBox="0 0 16 16" width="16" height="16"
                             fill="<?php echo $s < $r['stars'] ? esc_attr( $star_color ) : '#D1D5DB'; ?>"
                             xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                        </svg>
                        <?php endfor; ?>
                    </div>

                    <!-- Review text -->
                    <p class="rev-card__text"><?php echo esc_html( $r['text'] ); ?></p>

                    <!-- Reviewer footer -->
                    <div class="rev-card__footer">
                        <div class="rev-card__reviewer">
                            <?php if ( ! empty( $r['avatar'] ) ) : ?>
                            <img src="<?php echo esc_url( $r['avatar'] ); ?>"
                                 alt="<?php echo esc_attr( $r['name'] ); ?>"
                                 width="40" height="40" class="rev-card__avatar" loading="lazy">
                            <?php else : ?>
                            <span class="rev-card__avatar rev-card__avatar--initials"
                                  style="background:<?php echo esc_attr( bti_avatar_bg( $r['name'] ) ); ?>">
                                <?php echo esc_html( bti_initials( $r['name'] ) ); ?>
                            </span>
                            <?php endif; ?>
                            <div class="rev-card__reviewer-info">
                                <span class="rev-card__name"><?php echo esc_html( $r['name'] ); ?></span>
                                <span class="rev-card__ago"><?php echo esc_html( $r['ago'] ); ?></span>
                            </div>
                        </div>
                        <img src="<?php echo esc_url( $badge_src ); ?>"
                             alt="<?php echo esc_attr( $r['platform'] === 'google' ? 'Google' : 'Tripadvisor' ); ?>"
                             width="28" height="28" class="rev-card__badge" loading="lazy">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Dot pagination (skip index 0 — empty spacer) -->
            <div class="reviews-carousel__dots" id="rev-dots" aria-label="<?php esc_attr_e( 'Review navigation', 'bti-travel' ); ?>">
                <?php foreach ( $all_reviews as $i => $r ) :
                    if ( $i === 0 ) continue; // skip spacer dot
                ?>
                <button class="rev-dot<?php echo $i === 1 ? ' is-active' : ''; ?>"
                        data-index="<?php echo $i; ?>"
                        aria-label="<?php echo esc_attr( sprintf( __( 'Go to review %d', 'bti-travel' ), $i ) ); ?>">
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ── See more reviews CTAs ─────────────────────────── -->
        <div class="reviews-section__ctas pt-0 pt-md-3">
            <p class="reviews-section__cta-label"><?php esc_html_e( 'See more reviews', 'bti-travel' ); ?></p>
            <div class="reviews-section__cta-btns">
                <a href="https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html"
                   class="rev-cta-btn" target="_blank" rel="noopener noreferrer">
                    <img src="<?php echo esc_url( $rev_img . '/tripadvisor_60.svg' ); ?>"
                         alt="" width="48" loading="lazy" aria-hidden="true">
                    <div class="rev-cta-btn__text">
                        <span class="rev-cta-btn__name">Tripadvisor</span>
                        <span class="rev-cta-btn__sub"><?php esc_html_e( 'Back to Iceland Travel', 'bti-travel' ); ?></span>
                    </div>
                </a>
                <a href="https://www.google.com/search?sca_esv=ef91e3cdcba5483e&sxsrf=ANbL-n7CFJKxzzwQtrDbCii0I_DiGbR_Bw:1775873374620&si=AL3DRZEsmMGCryMMFSHJ3StBhOdZ2-6yYkXd_doETEE1OR-qOb9TJUy-XlutuhjIwX-sVT4R5Clj2Iq2mtHA8kuqqxLotvJAIkLR5gkhigEqt-rnoEmd-TsXV8i-GEGGQMIRlxYrZu3NNnviE0Qnmv-z1STFJTalaw%3D%3D&q=Back+To+Iceland+Travel+Reviews&sa=X&ved=2ahUKEwj_3qPt2-STAxXsUvUHHUieEFUQ0bkNegQIIxAH&biw=2729&bih=1238&dpr=2"
                   class="rev-cta-btn" target="_blank" rel="noopener noreferrer">
                    <img src="<?php echo esc_url( $rev_img . '/google-reviews_60.svg' ); ?>"
                         alt="" width="48" loading="lazy" aria-hidden="true">
                    <div class="rev-cta-btn__text">
                        <span class="rev-cta-btn__name">Google Reviews</span>
                        <span class="rev-cta-btn__sub"><?php esc_html_e( 'Back to Iceland Travel', 'bti-travel' ); ?></span>
                    </div>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- Back to Top -->
<button id="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'bti-travel' ); ?>">&#8593;</button>

<?php get_footer(); ?>
