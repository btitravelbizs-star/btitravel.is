<?php
/**
 * Template Name: Tour Product View
 * Template Post Type: page
 *
 * Full product page built from Bokun API data.
 * URL: /tour/?activity=12345
 */

$activity_id  = absint( $_GET['activity'] ?? 0 );
$channel_uuid = (string) get_option( 'bti_bokun_channel_uuid', '' );

// ── Fetch full activity from Bokun API ─────────────────────────
$activity = [];
$tour     = [];
if ( $activity_id ) {
    $api = new BTI_Bokun_API();
    if ( $api->is_configured() ) {
        $raw = $api->get_activity( $activity_id );
        if ( $raw ) {
            $activity = $raw;
            $tour     = BTI_Bokun_API::normalise_activity( $raw );
        }
    }
}

if ( ! $activity_id || empty( $tour ) ) {
    get_header();
    echo '<div class="tpv-error container"><div class="tpv-error__inner">';
    echo '<i class="bi bi-exclamation-circle"></i>';
    echo '<h1>' . esc_html__( 'Tour not found', 'bti-travel' ) . '</h1>';
    echo '<a href="' . esc_url( home_url( '/private-tours' ) ) . '" class="btn btn-primary">' . esc_html__( 'Browse Tours', 'bti-travel' ) . '</a>';
    echo '</div></div>';
    get_footer();
    return;
}

// ── Safe string helper ─────────────────────────────────────────
// Bokun sometimes returns text fields as multilingual arrays.
$bti_str = static function( $val, string $lang = 'EN' ): string {
    if ( is_array( $val ) ) {
        return (string) (
            $val[ $lang ]
            ?? $val[ strtolower( $lang ) ]
            ?? $val['value']
            ?? $val['text']
            ?? $val['name']
            ?? ( reset( $val ) ?: '' )
        );
    }
    return (string) $val;
};

// Short intro shown in hero
$short_desc = wp_strip_all_tags( $bti_str(
    $activity['excerpt']
    ?? $activity['shortDescription']
    ?? $activity['teaser']
    ?? $activity['summary']
    ?? ''
) );

// Rating
$rating  = $tour['rating'];
$reviews = $tour['reviews'];

// ── Hero background photo ──────────────────────────────────────
// Prefer the cover photo from Bokun. The single-activity API exposes it as
// `primaryPhoto`; the search API uses `keyPhoto`. `normalise_activity()`
// already resolves either of these into $tour['image_url'].
$hero_photo = '';

$cover = $activity['primaryPhoto'] ?? $activity['keyPhoto'] ?? null;
if ( $cover ) {
    $hero_photo = $cover['largeUrl'] ?? $cover['originalUrl'] ?? '';
    if ( ! $hero_photo && ! empty( $cover['derived'] ) ) {
        foreach ( $cover['derived'] as $d ) {
            if ( ( $d['name'] ?? '' ) === 'large' ) { $hero_photo = $d['url'] ?? $d['cleanUrl'] ?? ''; break; }
        }
        if ( ! $hero_photo ) $hero_photo = $cover['derived'][0]['url'] ?? $cover['derived'][0]['cleanUrl'] ?? '';
    }
}

// Fall back to the normalised image URL (which already covers cover-photo logic)
if ( ! $hero_photo ) $hero_photo = $tour['image_url'] ?? '';

// Last-resort: first photo in the gallery
if ( ! $hero_photo && ! empty( $activity['photos'][0] ) ) {
    $p          = $activity['photos'][0];
    $hero_photo = $p['largeUrl'] ?? $p['originalUrl'] ?? '';
    if ( ! $hero_photo && ! empty( $p['derived'] ) ) {
        foreach ( $p['derived'] as $d ) {
            if ( ( $d['name'] ?? '' ) === 'large' ) { $hero_photo = $d['url'] ?? ''; break; }
        }
        if ( ! $hero_photo ) $hero_photo = $p['derived'][0]['url'] ?? '';
    }
}

get_header();
?>

<!-- ── Hero ────────────────────────────────────────────────────── -->
<section class="tpv-hero">
    <?php if ( $hero_photo ) : ?>
        <img src="<?php echo esc_url( $hero_photo ); ?>" alt="<?php echo esc_attr( $tour['title'] ); ?>" class="tpv-hero__bg" loading="eager">
    <?php endif; ?>
    <div class="tpv-hero__overlay"></div>

    <div class="tpv-hero__inner container-fluid">

        <!-- Left: tour title + short description -->
        <div class="tpv-hero__text col-12 col-lg-6 text-start text-lg-left">
            <h1 class="tpv-hero__title pb-3"><?php echo esc_html( $tour['title'] ); ?></h1>
            <?php if ( $short_desc ) : ?>
                <p class="tpv-hero__desc"><?php echo esc_html( $short_desc ); ?></p>
            <?php endif; ?>
        </div>

        <!-- Right: TripAdvisor award + rating badges -->
        <div class="tpv-hero__badges col-12 col-lg-6 text-end text-lg-right">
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
                            <img src="<?php echo $star_fill; ?>" alt="" width="22" height="22" aria-hidden="true" loading="lazy" decoding="async">
                            <?php endfor; ?>
                            <img src="<?php echo $star_half; ?>" alt="" width="22" height="22" aria-hidden="true" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <!-- Row 2: label -->
                    <span class="hbadge__label"><?php esc_html_e( "Iceland's Top-rated Experience Provider", 'bti-travel' ); ?></span>
                </div>
            </div>
        </div><!-- /.tpv-hero__badges -->

        <!-- Mobile variant: simplified two-card layout (toggled by CSS at <768px) -->
        <div class="tpv-hero__badges col-12 text-end text-lg-right hbadge-mobile-only">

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
        </div><!-- /.tpv-hero__badges.hbadge-mobile-only -->

    </div><!-- /.tpv-hero__inner -->

</section>

<?php
// ── Breadcrumb ─────────────────────────────────────────────
// Prefer the explicit `from` query param (set by the listing-page
// tour-card link) so the parent crumb reflects the page the user
// came from. Fall back to the tour's Bokun-derived category.
$bti_from_slug  = isset( $_GET['from'] ) ? sanitize_key( $_GET['from'] ) : '';
$bti_categories = function_exists( 'bti_breadcrumb_categories' ) ? bti_breadcrumb_categories() : [];
$bti_parent_cat = ( $bti_from_slug && isset( $bti_categories[ $bti_from_slug ] ) )
    ? $bti_from_slug
    : bti_tour_category_slug( $tour );

get_template_part( 'template-parts/breadcrumb', null, [
    'level'         => 3,
    'category'      => $bti_parent_cat,
    'current_label' => $tour['title'],
    'variant'       => 'tour-product',
] );
?>


<!-- ── Bokun booking widget ────────────────────────────────────── -->
<section id="tpv-book" class="tpv-content section-pad py-xl-4">

    <!-- ── Trust strip ─────────────────────────────────────────────── -->
    <div class="tpv-trust container-fluid p-0 px-xl-5">
        <div class="container py-3 px-4 py-xl-4 px-xl-5">
            <span class="tpv-trust__item"><i class="bi bi-shield-check" aria-hidden="true"></i><?php esc_html_e( 'Fast & Secure Payments', 'bti-travel' ); ?></span>
            <span class="tpv-trust__item"><i class="bi bi-tag" aria-hidden="true"></i><?php esc_html_e( 'Best Price Guarantee', 'bti-travel' ); ?></span>
            <span class="tpv-trust__item"><i class="bi bi-credit-card" aria-hidden="true"></i><?php esc_html_e( 'Flexible Cancellation', 'bti-travel' ); ?></span>
            <span class="tpv-trust__item"><i class="bi bi-person-check" aria-hidden="true"></i><?php esc_html_e( 'Professional Guide', 'bti-travel' ); ?></span>
        </div>
    </div>

    <div class="container p-4 p-xl-0">

        <?php if ( $channel_uuid && $activity_id ) : ?>
            <div class="tpv-booking-full">
                <div class="bokunWidget"
                     data-src="https://widgets.bokun.io/online-sales/<?php echo esc_attr( $channel_uuid ); ?>/experience/<?php echo (int) $activity_id; ?>?partialView=1">
                </div>
                <noscript><?php esc_html_e( 'Please enable JavaScript in your browser to book this tour.', 'bti-travel' ); ?></noscript>
                <script>
                (function () {
                    if ( window.__bokunLoaderAdded ) return;
                    window.__bokunLoaderAdded = true;
                    var s = document.createElement('script');
                    s.type  = 'text/javascript';
                    s.async = true;
                    s.src   = 'https://widgets.bokun.io/assets/javascripts/apps/build/BokunWidgetsLoader.js?bookingChannelUUID=<?php echo esc_js( $channel_uuid ); ?>';
                    document.head.appendChild(s);
                })();
                </script>
            </div>
        <?php else : ?>
            <div class="tpv-booking__no-widget">
                <p><?php esc_html_e( 'Booking channel not configured.', 'bti-travel' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary">
                    <?php esc_html_e( 'Contact Us to Book', 'bti-travel' ); ?>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ── Tour Tips ────────────────────────────────────────────────── -->
<?php
$img_uri = get_template_directory_uri() . '/images';
$ta_url  = 'https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html';
$tel_url = 'tel:+3547896355';
$faq_url = home_url( '/faq' );
$bus_url = home_url( '/reykjavik-bus-stops-where-can-i-find-them-and-which-one-to-choose-for-my-tour-pickup/' );
$mailto  = 'mailto:info@btitravel.is?subject=' . rawurlencode( 'Customise tour: ' . ( $tour['title'] ?? '' ) );
?>
<section class="tour-tips section-pad p-xl-5">
    <div class="container-fluid p-4 p-xl-0 p-xxl-5">
        <div class="row g-4">

            <!-- ── Tripadvisor Travelers' Choice ── -->
            <div class="col-12 col-lg-6">
                <div class="tour-tips__card tour-tips__card--ta">
                    <div class="tour-tips__ta-row">
                        <div class="tour-tips__ta-head">
                            <img class="tour-tips__ta-mark"
                                 src="<?php echo esc_url( $img_uri . '/travellerchoice-620.svg' ); ?>"
                                 alt="<?php esc_attr_e( "Tripadvisor Travelers' Choice", 'bti-travel' ); ?>"
                                 loading="lazy">

                            <h3 class="tour-tips__ta-title">
                                <?php esc_html_e( 'Tripadvisor', 'bti-travel' ); ?><br>
                                <?php esc_html_e( 'Travelers&rsquo; Choice', 'bti-travel' ); ?><br>
                                <?php esc_html_e( 'Awards 2025', 'bti-travel' ); ?>
                            </h3>
                        </div>
                        <div class="tour-tips__ta-text">
                            <a class="tour-tips__visit"
                               href="<?php echo esc_url( $ta_url ); ?>"
                               target="_blank" rel="noopener noreferrer">
                                <span><?php esc_html_e( 'VISIT US', 'bti-travel' ); ?></span>
                                <svg width="6" height="10" viewBox="0 0 6 10" fill="none" aria-hidden="true">
                                    <path d="M1 1L5 5L1 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <img src="<?php echo esc_url( $img_uri . '/tripadvisor-wordmark.svg' ); ?>"
                                     alt="Tripadvisor" loading="lazy">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Booking questions ── -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="tour-tips__card tour-tips__card--ta">
                    <h3 class="tour-tips__card-title"><?php esc_html_e( 'Have booking questions?', 'bti-travel' ); ?></h3>
                    <ul class="tour-tips__links">
                        <li>
                            <a href="<?php echo esc_url( $tel_url ); ?>">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <?php esc_html_e( 'Call Now', 'bti-travel' ); ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( $faq_url ); ?>">
                                <i class="bi bi-question-circle" aria-hidden="true"></i>
                                <?php esc_html_e( 'FAQ', 'bti-travel' ); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- ── Important information ── -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="tour-tips__card tour-tips__card--ta">
                    <p class="tour-tips__notice">
                        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                        <span>
                            <strong><?php esc_html_e( 'Important information!', 'bti-travel' ); ?></strong>
                            <?php esc_html_e( 'On boarding, we accept EUR | USD | GBP (Currency of the day) or ISK. An individual, secure payment link is also available on boarding.', 'bti-travel' ); ?>
                        </span>
                    </p>
                </div>
            </div>

            <!-- ── Private Tour + Bus Stops (always 2-up) ── -->
            <div class="col-12">
                <div class="row g-3 g-md-4">

                    <!-- ── This is a PRIVATE TOUR ── -->
                    <div class="col-6">
                        <div class="tour-tips__card tour-tips__card--accent h-100">
                            <div class="tour-tips__icon">
                                <img src="<?php echo esc_url( $img_uri . '/good-to-know/icon-free-pickup.svg' ); ?>"
                                     alt="" aria-hidden="true" loading="lazy">
                            </div>
                            <div class="tour-tips__body">
                                <h3 class="tour-tips__card-title"><?php esc_html_e( 'Private Tour', 'bti-travel' ); ?></h3>
                                <p>
                                    <?php esc_html_e(
                                        'Tour customization within the estimated time is free. Longer tours are available for an extra fee. Contact:',
                                        'bti-travel'
                                    ); ?>
                                    <a class="tour-tips__email" href="<?php echo esc_url( $mailto ); ?>">info@btitravel.is</a>
                                    <?php esc_html_e( 'to make this tour truly yours!', 'bti-travel' ); ?>
                                </p>
                                <a class="tour-tips__btn" href="<?php echo esc_url( $mailto ); ?>">
                                    <?php esc_html_e( 'Email Us', 'bti-travel' ); ?>
                                    <i class="bi bi-send" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ── Bus Stops ── -->
                    <div class="col-6">
                        <div class="tour-tips__card tour-tips__card--accent h-100">
                            <div class="tour-tips__icon">
                                <img src="<?php echo esc_url( $img_uri . '/good-to-know/icon_48_bus.svg' ); ?>"
                                     alt="" aria-hidden="true" loading="lazy">
                            </div>
                            <div class="tour-tips__body">
                                <h3 class="tour-tips__card-title"><?php esc_html_e( 'Bus Stops', 'bti-travel' ); ?></h3>
                                <p>
                                    <?php esc_html_e(
                                        'NOTE: Some accommodations are located in bus-free zones, so guests may need to wait at a designated BUS STOP#. View the Bus Stop Map.',
                                        'bti-travel'
                                    ); ?>
                                </p>
                                <a class="tour-tips__btn" href="<?php echo esc_url( $bus_url ); ?>">
                                    <?php esc_html_e( 'Read More', 'bti-travel' ); ?>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<?php

get_template_part( 'template-parts/sections/good-to-know' );
// get_template_part( 'template-parts/sections/tripadvisor' );
?>

<!-- ── Sticky bottom book bar ──────────────────────────────────── -->
<?php if ( $channel_uuid && $activity_id ) : ?>
<aside class="tpv-book-bar" aria-label="<?php esc_attr_e( 'Booking', 'bti-travel' ); ?>">
    <div class="tpv-book-bar__inner">
        <div class="tpv-book-bar__price">
            <span class="tpv-book-bar__label"><?php esc_html_e( 'Price From', 'bti-travel' ); ?></span>
            <?php if ( ! empty( $tour['price'] ) ) : ?>
                <span class="tpv-book-bar__amount">
                    <strong><?php echo esc_html( $tour['currency'] ); ?></strong> <?php echo esc_html( $tour['price'] ); ?>
                </span>
            <?php else : ?>
                <span class="tpv-book-bar__amount"><strong><?php esc_html_e( 'Contact us', 'bti-travel' ); ?></strong></span>
            <?php endif; ?>
        </div>

        <?php
        // Bokun Booking Button widget. The BokunWidgetsLoader.js script (already
        // injected by the inline experience widget further up the page) detects
        // any element with class="bokunButton" + data-src and opens the booking
        // flow in a modal overlay on click. Uses the "experience-calendar"
        // widget type so the modal shows only the calendar/date picker, not
        // the full product page.
        $bokun_btn_src = sprintf(
            'https://widgets.bokun.io/online-sales/%s/experience-calendar/%d',
            $channel_uuid,
            (int) $activity_id
        );
        ?>
        <div class="bokunButton tpv-book-bar__btn-wrap" data-src="<?php echo esc_url( $bokun_btn_src ); ?>">
            <a href="#" class="tpv-book-bar__btn" role="button">
                <span><?php esc_html_e( 'BOOK NOW', 'bti-travel' ); ?></span>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</aside>
<?php endif; ?>

<?php
get_footer();
