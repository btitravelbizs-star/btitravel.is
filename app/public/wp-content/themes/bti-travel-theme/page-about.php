<?php
/**
 * Template Name: About Us
 * Template Post Type: page
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
get_template_part( 'template-parts/sections/hero-static' );

$img_uri    = get_template_directory_uri() . '/images';
$about_uri  = $img_uri . '/about';

// ── Tour guides — pulled from the bti_guide CPT (WP Admin → Guides) ──
// Title = name, Featured Image = photo, Editor content = bio. Order = page-attributes.
$guides_query = new WP_Query( [
    'post_type'      => 'bti_guide',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => [ 'menu_order' => 'ASC', 'date' => 'ASC' ],
] );

$guides = [];
if ( $guides_query->have_posts() ) {
    while ( $guides_query->have_posts() ) {
        $guides_query->the_post();
        $guides[] = [
            'name'  => get_the_title(),
            'photo' => get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: '',
            'bio'   => trim( wp_strip_all_tags( apply_filters( 'the_content', get_the_content() ) ) ),
        ];
    }
    wp_reset_postdata();
}

// ── Timeline (Our Story) ─────────────────────────────────────
// Each entry's images come from a FileBird folder (Media Library).
// Folder name must match exactly. `image` is the fallback when the folder is empty.
$timeline = [
    [
        'year'   => '2011',
        'title'  => __( 'The Beginning', 'bti-travel' ),
        'body'   => __( 'Back to Iceland is founded by Antanas and Vida with a passion for sharing Iceland through small group travel experiences.', 'bti-travel' ),
        'image'  => bti_webp_url( $about_uri . '/our-history/The Beginning.jpg' ),
        'folder' => 'About Us - The Beginning',
    ],
    [
        'year'   => '2011–2025',
        'title'  => __( 'Growing with Travelers', 'bti-travel' ),
        'body'   => __( 'Over the years, the company has welcomed thousands of travelers through private tours, family adventures, and minibus day tours.', 'bti-travel' ),
        'image'  => bti_webp_url( $about_uri . '/our-history/Growing with Travelers.jpg' ),
        'folder' => 'About Us - Growing with Travelers',
    ],
    [
        'year'   => '2025',
        'title'  => __( 'A New Chapter', 'bti-travel' ),
        'body'   => __( 'Back to Iceland remains family-run, continuing its legacy by offering personalized Iceland journeys with comfort, flexibility, and expert local guidance.', 'bti-travel' ),
        'image'  => bti_webp_url( $about_uri . '/our-history/A New Chapter.jpg' ),
        'folder' => 'About Us - A New Chapter',
    ],
    [
        'year'   => __( 'Today', 'bti-travel' ),
        'title'  => __( 'Focused on Private Iceland', 'bti-travel' ),
        'body'   => __( "Today our focus is creating exceptional private and custom tours designed around each traveler's interests and pace.", 'bti-travel' ),
        'image'  => bti_webp_url( $about_uri . '/our-history/Focused on Private Iceland.jpg' ),
        'folder' => 'About Us - Focused on Private Iceland',
    ],
];

// Resolve each timeline entry's image set from its FileBird folder.
// Falls back to the local `image` when the folder is missing/empty so the
// section keeps rendering during local dev or before folders are populated.
$timeline_images_map = [];
foreach ( $timeline as $i => &$t ) {
    $imgs = [];
    if ( ! empty( $t['folder'] ) && function_exists( 'bti_get_filebird_gallery' ) ) {
        foreach ( bti_get_filebird_gallery( $t['folder'] ) as $id ) {
            $full = wp_get_attachment_image_url( $id, 'full' );
            if ( ! $full ) continue;
            $imgs[] = [
                'src'   => $full,
                'thumb' => wp_get_attachment_image_url( $id, 'bti-card' ) ?: $full,
                'alt'   => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: get_the_title( $id ),
            ];
        }
    }
    if ( empty( $imgs ) && ! empty( $t['image'] ) ) {
        $imgs[] = [ 'src' => $t['image'], 'thumb' => $t['image'], 'alt' => $t['title'] ];
    }
    $t['images']               = $imgs;
    $t['image']                = $imgs[0]['src'] ?? '';
    $timeline_images_map[ $i ] = $imgs;
}
unset( $t );

// ── Fleet — list local images (skip HEIC, browsers can't render them) ─
$fleet_dir_first  = get_template_directory() . '/images/about/vehicles/first-row';
$fleet_dir_second = get_template_directory() . '/images/about/vehicles/second-row';
$fleet_url_first  = $about_uri . '/vehicles/first-row';
$fleet_url_second = $about_uri . '/vehicles/second-row';

$fleet_load = function ( $dir, $base_url ) {
    if ( ! is_dir( $dir ) ) return [];
    $files = glob( $dir . '/*.{png,jpg,jpeg,webp,PNG,JPG,JPEG,WEBP}', GLOB_BRACE ) ?: [];
    sort( $files );

    // Collapse to one entry per basename, preferring .webp when both exist —
    // the heavy original is kept on disk as a fallback while the gallery
    // serves the optimized .webp.
    $by_stem = [];
    foreach ( $files as $f ) {
        $stem = pathinfo( $f, PATHINFO_FILENAME );
        $ext  = strtolower( pathinfo( $f, PATHINFO_EXTENSION ) );
        if ( ! isset( $by_stem[ $stem ] ) || $ext === 'webp' ) {
            $by_stem[ $stem ] = $f;
        }
    }

    return array_map( function ( $f ) use ( $base_url ) {
        $name = basename( $f );
        return [
            'src'   => $base_url . '/' . rawurlencode( $name ),
            'thumb' => $base_url . '/' . rawurlencode( $name ),
            'alt'   => pathinfo( $name, PATHINFO_FILENAME ),
        ];
    }, array_values( $by_stem ) );
};

$fleet_first  = $fleet_load( $fleet_dir_first,  $fleet_url_first );
$fleet_second = $fleet_load( $fleet_dir_second, $fleet_url_second );
$fleet_all    = array_merge( $fleet_first, $fleet_second );

// ── About Us Gallery — FileBird folder ───────────────────────
$gallery_slides = [];
if ( function_exists( 'bti_get_filebird_gallery' ) ) {
    $ids = bti_get_filebird_gallery( 'About Us Gallery' );
    if ( ! empty( $ids ) ) {
        shuffle( $ids ); // randomise on each page load (mirrors Gems of Iceland)
    }
    foreach ( $ids as $id ) {
        $full = wp_get_attachment_image_url( $id, 'full' );
        if ( ! $full ) continue;
        $gallery_slides[] = [
            'src'   => $full,
            'thumb' => wp_get_attachment_image_url( $id, 'bti-card' ) ?: $full,
            'alt'   => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: get_the_title( $id ),
        ];
    }
}
?>

<!-- ============================================================
     ABOUT — Trust strip + "YOUR NEXT ADVENTURE AWAITS" CTA
     ============================================================ -->
<section class="about-trust section-pad py-3 p-xl-5">
    <div class="container-fluid p-4 p-xl-0 p-xxl-5">

        <div class="about-trust__row">
            <div class="about-trust__item">
                <img src="<?php echo esc_url( $about_uri . '/icon-experienced-local-guides.svg' ); ?>" alt="" aria-hidden="true" loading="lazy">
                <div>
                    <h3><?php esc_html_e( 'Experienced Local Guides', 'bti-travel' ); ?></h3>
                    <p><?php esc_html_e( 'Our guides are passionate locals who know Iceland inside out and turn each trip into a story.', 'bti-travel' ); ?></p>
                </div>
            </div>
            <div class="about-trust__item">
                <img src="<?php echo esc_url( $about_uri . '/icon-buses-cleaned-daily.svg' ); ?>" alt="" aria-hidden="true" loading="lazy">
                <div>
                    <h3><?php esc_html_e( 'Buses Cleaned Daily', 'bti-travel' ); ?></h3>
                    <p><?php esc_html_e( 'Our buses are thoroughly disinfected every day and have hand sanitizer available during the tour.', 'bti-travel' ); ?></p>
                </div>
            </div>
            <div class="about-trust__item">
                <img src="<?php echo esc_url( $about_uri . '/icon-trusted-tour-operator.svg' ); ?>" alt="" aria-hidden="true" loading="lazy">
                <div>
                    <h3><?php esc_html_e( 'Trusted Tour Operator', 'bti-travel' ); ?></h3>
                    <p><?php esc_html_e( 'Thousands of 5-star reviews. Join the tens of thousands of travelers who have toured with us.', 'bti-travel' ); ?></p>
                </div>
            </div>
        </div>

        <div class="about-cta js-reveal px-xxl-5">
            <div class="about-cta__lead">
                <div class="about-cta__media">
                    <video class="about-cta__video" autoplay muted loop playsinline preload="metadata">
                        <source src="<?php echo esc_url( $about_uri . '/about-us-intro.mp4' ); ?>" type="video/mp4">
                    </video>
                </div>

                <h2 class="about-cta__heading"><?php esc_html_e( 'YOUR NEXT ADVENTURE AWAITS', 'bti-travel' ); ?></h2>
            </div>

            <a href="#about-our-guides" class="about-cta__btn"
               aria-label="<?php esc_attr_e( 'Scroll down to explore more', 'bti-travel' ); ?>">
                <span class="about-cta__btn-text">
                    <span><?php esc_html_e( 'Scroll down', 'bti-travel' ); ?></span>
                    <span><?php esc_html_e( 'Explore more', 'bti-travel' ); ?></span>
                </span>
                <span class="about-cta__btn-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="none">
                        <path d="M8 3v10M4 9l4 4 4-4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </a>
        </div>

    </div>
</section>

<!-- ============================================================
     ABOUT — OUR EXPERT GUIDES
     ============================================================ -->
<section id="about-our-guides" class="about-guides section-pad py-3 p-xl-5">
    <div class="container-fluid p-4 p-xxl-5">
        <h2 class="section-title about-section-heading"><?php esc_html_e( 'Our Expert Guides', 'bti-travel' ); ?></h2>
        <div class="about-guides__grid">
            <?php foreach ( $guides as $g ) : ?>
                <article class="guide-card">
                    <div class="guide-card__photo">
                        <img src="<?php echo esc_url( $g['photo'] ); ?>" alt="<?php echo esc_attr( $g['name'] ); ?>" loading="lazy">
                    </div>
                    <div class="guide-card__body">
                        <h3 class="guide-card__name"><?php echo esc_html( $g['name'] ); ?></h3>
                        <p class="guide-card__bio"><?php echo esc_html( $g['bio'] ); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     ABOUT — IN GOOD HANDS (split copy + image)
     ============================================================ -->
<section class="about-good-hands section-pad py-3 p-xl-5">
    <div class="container-fluid p-4 p-xl-0 p-xxl-5">
        <div class="row align-items-center">
            <div class="col-12 col-lg-6 m-0 pe-xl-5 pe-xxl-5">
                <h2 class="section-title about-section-heading"><?php esc_html_e( 'YOUR ARE IN GOOD HANDS!', 'bti-travel' ); ?></h2>
                <p>
                    <?php esc_html_e( 'Our tours are operated in late-model premium vehicles, including Sprinters, V-Classes, Suburbans, Land Rovers, and Land Cruisers.', 'bti-travel' ); ?>
                </p>
                <p>
                    <?php esc_html_e( 'Our professional driver-guides combine local knowledge, storytelling, and adventurous expertise to create an experience that goes beyond simply visiting destinations.', 'bti-travel' ); ?>
                </p>
            </div>
            <div class="col-12 col-lg-6 m-0 ps-xl-5 ps-xxl-5">
                <div class="about-good-hands__image">
                    <img src="<?php echo esc_url( bti_webp_url( $about_uri . '/your-are-in-good-hands-img.png' ) ); ?>" alt="<?php esc_attr_e( 'Back to Iceland Travel premium tour vehicle on an Icelandic road', 'bti-travel' ); ?>" loading="lazy" decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ABOUT — YOUR ADVENTURE STARTS HERE
     ============================================================ -->
<section class="about-adventure section-pad py-3 p-xl-5">
    <div class="container-fluid p-4 p-xl-0 p-xxl-5">
        <div class="row align-items-center">
            <div class="col-12 col-lg-6 pe-xl-5 pe-xxl-5">
                <h2 class="section-title about-section-heading"><?php esc_html_e( 'Your adventure starts here!', 'bti-travel' ); ?></h2>
                <div class="about-adventure__image">
                    <img src="<?php echo esc_url( bti_webp_url( $about_uri . '/your-adventure-starts-here-img.png' ) ); ?>" alt="<?php esc_attr_e( 'Travelers exploring an Icelandic landscape with Back to Iceland Travel', 'bti-travel' ); ?>" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-lg-6 pt-4 pt-xl-0 ps-xl-5 ps-xxl-5 about-adventure__copy">
                <p><strong><?php esc_html_e( 'Iceland…', 'bti-travel' ); ?></strong> <?php esc_html_e( "is awesome. But you already know that otherwise, you wouldn't be thinking about coming here.", 'bti-travel' ); ?></p>
                <p>
                    <?php esc_html_e( "We know that too. We organize tours primarily because we love Iceland. That's why we would like for you to experience Iceland in the best possible way. Not in a crowded, old bus, with a grumpy guide who doesn't give a damn... It could ruin your stay here.", 'bti-travel' ); ?>
                </p>
                <p><strong><?php esc_html_e( 'It will never happen with us!', 'bti-travel' ); ?></strong></p>
                <p>
                    <?php esc_html_e( "Our guides love Iceland and you can tell that the moment you step into the minibus. Funny, friendly very knowledgeable and highly informative! A trip with our guides is a true adventure. A lot of our guests even stop in contact with them afterwards. On every tour, we very often play in places that other companies don't and we do what's possible to make your trip to Iceland stay in your memory for a really loooong time.", 'bti-travel' ); ?>
                </p>
                <p>
                    <?php esc_html_e( "For your convenience, we operate only with smaller groups and use brand new comfortable Mercedes minibuses with 19 seats, while we really awesome for long trips (and you must know that we have a lot of ground to cover during every tour). Our minibuses have free WiFi and USB sockets for everyone/seat where you can charge your devices.", 'bti-travel' ); ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ABOUT — READY TO EXPLORE (callout band)
     ============================================================ -->
<section class="about-cta-band section-pad pt-3 pt-xl-5 px-xl-5 pb-0">
    <div class="container-fluid p-4 pt-xl-0 pt-xxl-5">
        <div class="about-cta-band__inner" style="background-image: url('<?php echo esc_url( bti_webp_url( $about_uri . '/cta-bg.jpg' ) ); ?>');">
            <div class="about-cta-band__overlay" aria-hidden="true"></div>

            <div class="about-cta-band__copy">
                <h3 class="section-title about-cta-band__heading"><?php esc_html_e( 'Ready to explore Iceland your way?', 'bti-travel' ); ?></h3>
                <p class="about-cta-band__desc"><?php esc_html_e( 'Explore our tours or contact us to create a custom Iceland adventure tailored to your interests.', 'bti-travel' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/private-tours' ) ); ?>" class="about-cta-band__btn">
                    <span class="about-cta-band__btn-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 16 16" fill="none">
                            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <?php esc_html_e( 'Explore Private Tours', 'bti-travel' ); ?>
                </a>
            </div>

            <div class="about-cta-band__partner">
                <img class="about-cta-band__partner-mark"
                     src="<?php echo esc_url( bti_webp_url( $img_uri . '/auth-dealer.png' ) ); ?>"
                     alt="<?php esc_attr_e( 'Authorized by The Icelandic Tourist Board', 'bti-travel' ); ?>" loading="lazy" decoding="async">
                <p class="about-cta-band__partner-text">
                    <?php esc_html_e( 'BTI Travel is authorised by', 'bti-travel' ); ?><br>
                    <strong><?php esc_html_e( 'The Icelandic Tourist Board', 'bti-travel' ); ?></strong>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ABOUT — PARTNERS BAND (Northern Lights ambient image + logos)
     ============================================================ -->
<section class="about-partners section-pad pt-0 pb-0 pb-xl-5 px-xl-5">
    <div class="container-fluid px-4 pt-0 pb-4 pt-xl-5 pb-xl-0 pb-xxl-5">
        <div class="about-partners__inner">
            <div class="about-partners__media">
                <img src="<?php echo esc_url( $about_uri . '/partners-ambient-northern-lights.webp' ); ?>" alt="<?php esc_attr_e( 'Northern Lights aurora over Iceland', 'bti-travel' ); ?>" loading="lazy">
            </div>
            <div class="about-partners__copy pt-0 pt-xl-3">
                <p>
                    <strong><?php esc_html_e( 'Back To Iceland', 'bti-travel' ); ?></strong>
                    <?php esc_html_e( "has a long history of operating small group minibus tours. While our primary focus is now on private travel, we continue to connect travelers with high-quality scheduled tours through a curated selection of trusted partners.", 'bti-travel' ); ?>
                </p>
                <p>
                    <?php esc_html_e( "These are companies we know personally and work with regularly, allowing us to confidently recommend some of the best classic Iceland experiences available.", 'bti-travel' ); ?>
                </p>

                <div class="about-partners__badge">
                    <img class="about-partners__badge-mark"
                         src="<?php echo esc_url( bti_webp_url( $img_uri . '/operated-trusted-partners.png' ) ); ?>"
                         alt="" loading="lazy" decoding="async">
                    <span class="about-partners__badge-text">
                        <?php esc_html_e( 'OPERATED BY OUR', 'bti-travel' ); ?><br>
                        <?php esc_html_e( 'TRUSTED LOCAL PARTNER', 'bti-travel' ); ?>
                    </span>
                </div>

                <div class="about-partners__logos">
                    <img src="<?php echo esc_url( $img_uri . '/eastwest-logo.svg' ); ?>" alt="EastWest" loading="lazy">
                    <img src="<?php echo esc_url( $img_uri . '/troll-is-logo.svg' ); ?>" alt="Troll.is" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ABOUT — OUR STORY (horizontal timeline)
     ============================================================ -->
<section class="about-story section-pad p-0 py-xxl-5">
    <div class="container-fluid py-5 py-xxl-5">
        <div class="px-4 pb-4 pb-xxl-0 px-xxl-5"><h2 class="about-section-heading px-xxl-5"><?php esc_html_e( 'OUR STORY', 'bti-travel' ); ?></h2></div>

        <div class="about-timeline" role="region" aria-label="<?php esc_attr_e( 'Company timeline', 'bti-travel' ); ?>" tabindex="0" data-gallery="about-timeline">
            <div class="about-timeline__track">
                <div class="about-timeline__line" aria-hidden="true"></div>
                <div class="about-timeline__items">
                    <?php foreach ( $timeline as $i => $t ) : ?>
                        <article class="about-timeline__item">
                            <h3 class="about-timeline__year"><?php echo esc_html( $t['year'] ); ?></h3>
                            <span class="about-timeline__dot" aria-hidden="true"></span>
                            <div class="about-timeline__card">
                                <h4 class="about-timeline__title"><?php echo esc_html( $t['title'] ); ?></h4>
                                <p class="about-timeline__body"><?php echo esc_html( $t['body'] ); ?></p>
                                <?php if ( ! empty( $t['image'] ) ) : ?>
                                    <button type="button"
                                            class="about-timeline__image"
                                            data-lightbox="about-timeline"
                                            data-index="<?php echo (int) $i; ?>"
                                            aria-label="<?php echo esc_attr( sprintf( __( 'Open photos for %s', 'bti-travel' ), $t['title'] ) ); ?>">
                                        <img src="<?php echo esc_url( $t['image'] ); ?>" alt="<?php echo esc_attr( $t['title'] ); ?>" loading="lazy">
                                    </button>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline lightbox (reuses .fg-lightbox markup; per-card image set) -->
    <div id="about-timeline-lightbox" class="fg-lightbox" aria-hidden="true" role="dialog" aria-modal="true"
         aria-label="<?php esc_attr_e( 'Timeline photos', 'bti-travel' ); ?>">
        <button class="fg-lightbox__close" aria-label="<?php esc_attr_e( 'Close gallery', 'bti-travel' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708z"/>
            </svg>
        </button>
        <div class="fg-lightbox__body">
            <button class="fg-lightbox__nav fg-lightbox__prev" aria-label="<?php esc_attr_e( 'Previous image', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                </svg>
            </button>
            <div class="fg-lightbox__stage">
                <img src="" alt="" class="fg-lightbox__img" />
                <div class="fg-lightbox__counter"></div>
            </div>
            <button class="fg-lightbox__nav fg-lightbox__next" aria-label="<?php esc_attr_e( 'Next image', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1 -.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </button>
        </div>
        <div class="fg-lightbox__thumbs-wrap">
            <div class="fg-lightbox__thumbs"></div>
        </div>
    </div>
    <div class="fg-lightbox__backdrop" id="about-timeline-lightbox-backdrop" aria-hidden="true"></div>
    <script>window.aboutTimelineImagesMap=<?php echo wp_json_encode( $timeline_images_map ); ?>;</script>
</section>

<!-- ============================================================
     ABOUT — OUR FLEET (asymmetric grid + lightbox)
     ============================================================ -->
<?php if ( ! empty( $fleet_all ) ) :
    $fleet_total      = count( $fleet_all );
    $first_row_count  = count( $fleet_first );
    $clean_safe_badge = $about_uri . '/clean-safe-300x300-1.webp';

    $render_tile = function ( $img, $i ) {
        printf(
            '<button type="button" class="about-fleet__tile" data-lightbox="fleet" data-index="%d" aria-label="%s">
                <img src="%s" alt="%s" loading="lazy">
            </button>',
            (int) $i,
            esc_attr( sprintf( __( 'Open photo %d of fleet gallery', 'bti-travel' ), $i + 1 ) ),
            esc_url( $img['thumb'] ),
            esc_attr( $img['alt'] )
        );
    };
?>
<section class="about-fleet section-pad p-4 mt-3 mb-4 mb-xl-0 mt-xl-0 p-xl-5">
    <div class="container-fluid p-0 p-xxl-5">
        <h2 class="about-section-heading"><?php esc_html_e( 'OUR FLEET', 'bti-travel' ); ?></h2>

        <div class="about-fleet__gallery" data-gallery="fleet">

            <!-- Row 1: 3-column hero strip with Clean & Safe badge overlay -->
            <?php if ( ! empty( $fleet_first ) ) : ?>
            <div class="about-fleet__row about-fleet__row--top">
                <?php foreach ( $fleet_first as $i => $img ) {
                    $render_tile( $img, $i );
                } ?>
                <img class="about-fleet__badge"
                     src="<?php echo esc_url( $clean_safe_badge ); ?>"
                     alt="<?php esc_attr_e( 'Clean &amp; Safe — Icelandic Tourist Board', 'bti-travel' ); ?>"
                     loading="lazy">
            </div>
            <?php endif; ?>

            <!-- Row 2: 4-column × 2-row supporting grid -->
            <?php if ( ! empty( $fleet_second ) ) : ?>
            <div class="about-fleet__row about-fleet__row--bottom">
                <?php foreach ( $fleet_second as $offset => $img ) {
                    $render_tile( $img, $first_row_count + $offset );
                } ?>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- Fleet lightbox (reuses .fg-lightbox markup) -->
    <div id="fleet-lightbox" class="fg-lightbox" aria-hidden="true" role="dialog" aria-modal="true"
         aria-label="<?php esc_attr_e( 'Fleet gallery', 'bti-travel' ); ?>">
        <button class="fg-lightbox__close" aria-label="<?php esc_attr_e( 'Close gallery', 'bti-travel' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708z"/>
            </svg>
        </button>
        <div class="fg-lightbox__body">
            <button class="fg-lightbox__nav fg-lightbox__prev" aria-label="<?php esc_attr_e( 'Previous image', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                </svg>
            </button>
            <div class="fg-lightbox__stage">
                <img src="" alt="" class="fg-lightbox__img" />
                <div class="fg-lightbox__counter"></div>
            </div>
            <button class="fg-lightbox__nav fg-lightbox__next" aria-label="<?php esc_attr_e( 'Next image', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </button>
        </div>
        <div class="fg-lightbox__thumbs-wrap">
            <div class="fg-lightbox__thumbs">
                <?php foreach ( $fleet_all as $i => $img ) : ?>
                    <button class="fg-lightbox__thumb" data-index="<?php echo (int) $i; ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'View image %1$d of %2$d', 'bti-travel' ), $i + 1, $fleet_total ) ); ?>">
                        <img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="" loading="lazy" />
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="fg-lightbox__backdrop" id="fleet-lightbox-backdrop" aria-hidden="true"></div>
    <script>window.fleetGalleryImages=<?php echo wp_json_encode( array_values( $fleet_all ) ); ?>;</script>
</section>
<?php endif; ?>

<!-- ============================================================
     ABOUT — TRIPADVISOR AWARDS (dedicated to About page)
     ============================================================ -->
<?php get_template_part( 'template-parts/sections/tripadvisor-awards' ); ?>

<!-- ============================================================
     ABOUT — GALLERY (FileBird "About Us Gallery" + lightbox)
     ============================================================ -->
<?php if ( ! empty( $gallery_slides ) ) :
    $gallery_total = count( $gallery_slides );
    $grid_count    = 7; // visible tiles in the asymmetric grid (1 + wide + 2 + 2)
    $grid_slides   = array_slice( $gallery_slides, 0, $grid_count );
    $remaining     = max( 0, $gallery_total - count( $grid_slides ) );
    // Mobile shows 6 tiles (3x2). When the desktop grid is full (7 tiles),
    // the hidden 7th photo joins `$remaining`, so the 6th tile shows +(N+1).
    $mobile_more   = ( count( $grid_slides ) >= 7 ) ? ( $remaining + 1 ) : 0;
?>
<section class="about-gallery section-pad py-3 p-xxl-5">
    <div class="container-fluid p-4 p-xxl-5">
        <h2 class="about-section-heading"><?php esc_html_e( 'GALLERY', 'bti-travel' ); ?></h2>

        <div class="about-gallery__grid" data-gallery="about-gallery"
             <?php if ( $mobile_more > 0 ) : ?>style="--mobile-more: '+<?php echo (int) $mobile_more; ?>';"<?php endif; ?>>
            <?php foreach ( $grid_slides as $i => $g ) :
                $is_wide = ( 1 === $i ); // 2nd tile spans 2x2
                $is_last = ( $i === count( $grid_slides ) - 1 ) && $remaining > 0;
                $cls     = '';
                if ( $is_wide ) $cls .= ' about-gallery__tile--wide';
                if ( $is_last ) $cls .= ' about-gallery__tile--more';
            ?>
                <button type="button" class="about-gallery__tile<?php echo esc_attr( $cls ); ?>"
                        data-lightbox="about-gallery" data-index="<?php echo (int) $i; ?>"
                        aria-label="<?php echo $is_last
                            ? esc_attr( sprintf( __( 'View all %d photos', 'bti-travel' ), $gallery_total ) )
                            : esc_attr( sprintf( __( 'Open photo %1$d of %2$d', 'bti-travel' ), $i + 1, $gallery_total ) ); ?>">
                    <img src="<?php echo esc_url( $g['thumb'] ); ?>" alt="<?php echo esc_attr( $g['alt'] ); ?>" loading="lazy">
                    <?php if ( $is_last ) : ?>
                        <span class="about-gallery__more-overlay" aria-hidden="true">+<?php echo (int) $remaining; ?></span>
                    <?php endif; ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Gallery lightbox -->
    <div id="about-gallery-lightbox" class="fg-lightbox" aria-hidden="true" role="dialog" aria-modal="true"
         aria-label="<?php esc_attr_e( 'About Us Gallery', 'bti-travel' ); ?>">
        <button class="fg-lightbox__close" aria-label="<?php esc_attr_e( 'Close gallery', 'bti-travel' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708z"/>
            </svg>
        </button>
        <div class="fg-lightbox__body">
            <button class="fg-lightbox__nav fg-lightbox__prev" aria-label="<?php esc_attr_e( 'Previous image', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                </svg>
            </button>
            <div class="fg-lightbox__stage">
                <img src="" alt="" class="fg-lightbox__img" />
                <div class="fg-lightbox__counter"></div>
            </div>
            <button class="fg-lightbox__nav fg-lightbox__next" aria-label="<?php esc_attr_e( 'Next image', 'bti-travel' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </button>
        </div>
        <div class="fg-lightbox__thumbs-wrap">
            <div class="fg-lightbox__thumbs">
                <?php foreach ( $gallery_slides as $i => $g ) : ?>
                    <button class="fg-lightbox__thumb" data-index="<?php echo (int) $i; ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'View image %1$d of %2$d', 'bti-travel' ), $i + 1, $gallery_total ) ); ?>">
                        <img src="<?php echo esc_url( $g['thumb'] ); ?>" alt="" loading="lazy" />
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="fg-lightbox__backdrop" id="about-gallery-lightbox-backdrop" aria-hidden="true"></div>
    <script>window.aboutGalleryImages=<?php echo wp_json_encode( array_values( $gallery_slides ) ); ?>;</script>
</section>
<?php endif; ?>

<?php
get_footer();
