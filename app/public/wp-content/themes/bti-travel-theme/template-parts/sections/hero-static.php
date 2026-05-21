<?php
/**
 * Section: Static Hero Banner
 * Used on all main pages except Home (which uses the Swiper).
 *
 * - For Private Tours, Mini Bus Day Tours, Northern Lights and Private Airport
 *   Transfer the hero uses a video background and reuses the homepage's
 *   `hero-slide__bottom` layout (title/desc/CTA on the left + hbadge cards on
 *   the right).
 * - For all other pages it falls back to the existing image-based banner.
 *
 * ACF Fields (registered in inc/acf-fields.php):
 *   hero_badge       — Text   (optional eyebrow label)
 *   hero_heading     — Text
 *   hero_subheading  — Textarea
 *   hero_bg_image    — Image  (returns array)
 *   hero_cta_label   — Text
 *   hero_cta_url     — URL
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$badge   = get_field( 'hero_badge' );
$heading = get_field( 'hero_heading' );
$sub     = get_field( 'hero_subheading' );
$bg      = get_field( 'hero_bg_image' );
$cta_l   = get_field( 'hero_cta_label' );
$cta_u   = get_field( 'hero_cta_url' );
$bg_url  = $bg['url'] ?? '';

// Map page template OR slug → hero video file
$videos_uri    = get_template_directory_uri() . '/videos';
$img_uri       = get_template_directory_uri() . '/images';
$tpl_video_map = [
    'page-private-tours.php'            => 'hero-private-tour.mp4',
    'page-minibus-day-tours.php'        => 'hero-mini-bus-day-tours.mp4',
    'page-northern-lights.php'          => 'hero-northern-lights.mp4',
    'page-private-airport-transfer.php' => 'hero-private-transfer.mp4',
    'page-tailor-made-tours.php'        => 'hero-tailor-made-tours.mp4',
    'page-faq.php'                      => 'hero-faq.mp4',
];
$slug_video_map = [
    'private-tours'            => 'hero-private-tour.mp4',
    'minibus-day-tours'        => 'hero-mini-bus-day-tours.mp4',
    'northern-lights'          => 'hero-northern-lights.mp4',
    'private-airport-transfer' => 'hero-private-transfer.mp4',
    'tailor-made-tours'        => 'hero-tailor-made-tours.mp4',
    'faq'                      => 'hero-faq.mp4',
];

// Some pages keep their hero video in /images/<page>/ rather than /videos/.
$tpl_video_url_map = [
    'page-about.php' => $img_uri . '/about/hero-about-us.mp4',
];
$slug_video_url_map = [
    'about' => $img_uri . '/about/hero-about-us.mp4',
];

// Pages that use the rich hero layout (badge cards on the right). Pages here
// without a video entry render the same layout with the ACF image background.
$rich_layout_templates = [
    'page-private-tours.php',
    'page-minibus-day-tours.php',
    'page-northern-lights.php',
    'page-private-airport-transfer.php',
    'page-tailor-made-tours.php',
    'page-faq.php',
    'page-about.php',
];

$video_file = '';
$video_url  = '';
$tpl        = '';
$slug       = '';
if ( is_page() ) {
    $tpl        = get_page_template_slug( get_the_ID() );
    $slug       = get_post_field( 'post_name', get_the_ID() );
    $video_url  = $tpl_video_url_map[ $tpl ] ?? $slug_video_url_map[ $slug ] ?? '';
    if ( ! $video_url ) {
        $video_file = $tpl_video_map[ $tpl ] ?? $slug_video_map[ $slug ] ?? '';
        $video_url  = $video_file ? $videos_uri . '/' . $video_file : '';
    }
}

$is_rich_layout = $video_url || ( $tpl && in_array( $tpl, $rich_layout_templates, true ) );

if ( $is_rich_layout ) :
    ?>
    <section class="hero-slide hero-slide--standalone <?php echo $video_url ? '' : 'hero-slide--image'; ?>" aria-label="<?php echo esc_attr( $heading ?: __( 'Hero banner', 'bti-travel' ) ); ?>"<?php echo ! $video_url && $bg_url ? ' style="background-image:url(' . esc_url( $bg_url ) . ')"' : ''; ?>>

        <?php if ( $video_url ) : ?>
            <!-- Video background -->
            <video class="hero-slide__video" autoplay muted loop playsinline preload="metadata">
                <source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
            </video>
        <?php endif; ?>

        <!-- Dark gradient overlay -->
        <div class="hero-slide__overlay" aria-hidden="true"></div>

        <!-- Hero contents -->
        <div class="hero-slide__contents container-fluid text-center p-xl-4 p-xxl-5">
            <div class="hero-slide__bottom row align-items-end p-xl-4 p-xxl-5">

                <!-- Left: page title + description + CTA -->
                <div class="hero-slide__left col-12 col-lg-6 pt-0 px-3 px-xxl-0 pb-xxl-0 text-start text-lg-left">
                    <?php if ( $heading ) : ?>
                        <h1 class="hero-slide__title pb-3 m-0"><?php echo esc_html( $heading ); ?></h1>
                    <?php endif; ?>
                    <?php if ( $sub ) : ?>
                        <p class="hero-slide__desc"><?php echo esc_html( $sub ); ?></p>
                    <?php endif; ?>
                    <?php if ( $cta_l && $cta_u ) : ?>
                        <a href="<?php echo esc_url( $cta_u ); ?>" class="hero-slide__cta">
                            <div class="hero-slide__cta-content">
                                <div class="hero-slide__cta-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.5 12C1.5 11.8011 1.57902 11.6103 1.71967 11.4696C1.86032 11.329 2.05109 11.25 2.25 11.25H19.9395L15.219 6.53097C15.0782 6.39014 14.9991 6.19913 14.9991 5.99997C14.9991 5.80081 15.0782 5.6098 15.219 5.46897C15.3598 5.32814 15.5508 5.24902 15.75 5.24902C15.9492 5.24902 16.1402 5.32814 16.281 5.46897L22.281 11.469C22.3508 11.5386 22.4063 11.6214 22.4441 11.7125C22.4819 11.8036 22.5013 11.9013 22.5013 12C22.5013 12.0986 22.4819 12.1963 22.4441 12.2874C22.4063 12.3785 22.3508 12.4613 22.281 12.531L16.281 18.531C16.1402 18.6718 15.9492 18.7509 15.75 18.7509C15.5508 18.7509 15.3598 18.6718 15.219 18.531C15.0782 18.3901 14.9991 18.1991 14.9991 18C14.9991 17.8008 15.0782 17.6098 15.219 17.469L19.9395 12.75H2.25C2.05109 12.75 1.86032 12.671 1.71967 12.5303C1.57902 12.3896 1.5 12.1989 1.5 12Z" fill="#228257"/>
                                    </svg>
                                </div>
                                <span class="hero-slide__cta-label"><?php echo esc_html( $cta_l ); ?></span>
                            </div>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Right: TripAdvisor award + rating cards (mirrors the homepage hero) -->
                <div class="hero-slide__right col-12 col-lg-6 p-4 p-xxl-0 text-end text-lg-right">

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
                        <div class="hbadge__divider" aria-hidden="true"></div>
                        <div class="hbadge__review">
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
                                    $star_fill = esc_url( $img_uri . '/bi-star-fill.svg' );
                                    $star_half = esc_url( $img_uri . '/bi-star-half.svg' );
                                    for ( $s = 0; $s < 4; $s++ ) :
                                        ?>
                                        <img src="<?php echo $star_fill; ?>" alt="" width="22" height="22" aria-hidden="true" loading="lazy" decoding="async">
                                    <?php endfor; ?>
                                    <img src="<?php echo $star_half; ?>" alt="" width="22" height="22" aria-hidden="true" loading="lazy" decoding="async">
                                </div>
                            </div>
                            <span class="hbadge__label"><?php esc_html_e( "Iceland's Top-rated Experience Provider", 'bti-travel' ); ?></span>
                        </div>
                    </div>
                </div><!-- /.hero-slide__right -->

                <!-- Mobile variant: simplified two-card layout (toggled by CSS at <768px) -->
                <div class="hero-slide__right col-12 col-lg-6 px-3 pt-0 pb-4 text-end text-lg-right hbadge-mobile-only">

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
                        <div class="hbadge__score-wrap">
                            <img src="<?php echo esc_url( "$img_uri/review-branch-right.svg" ); ?>"
                                 class="hbadge__branch2" alt="" aria-hidden="true" loading="lazy">
                            <span class="hbadge__score2">4.9</span>
                            <img src="<?php echo esc_url( "$img_uri/review-branch-left.svg" ); ?>"
                                 class="hbadge__branch2" alt="" aria-hidden="true" loading="lazy">
                        </div>
                        <div class="hbadge__review">
                            <span class="hbadge__count"><?php esc_html_e( '1,000+ Top-rated Experience', 'bti-travel' ); ?></span>
                        </div>
                    </div>
                </div><!-- /.hero-slide__right.hbadge-mobile-only -->

            </div><!-- /.hero-slide__bottom -->
        </div><!-- /.hero-slide__contents -->
    </section>

<?php else : ?>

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

<?php endif; ?>

<?php
// ── Breadcrumb (sits directly under the hero banner) ───────────
$bti_bc_label = is_singular() ? get_the_title() : ( $heading ?: wp_get_document_title() );
if ( $bti_bc_label ) {
    get_template_part( 'template-parts/breadcrumb', null, [
        'level'         => 2,
        'current_label' => $bti_bc_label,
    ] );
}
?>
