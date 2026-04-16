<?php
/**
 * Template Name: Tour Product View
 * Template Post Type: page
 *
 * Full product page built from Bokun API data.
 * URL: /tour/?activity=12345
 *
 * Layout:
 *  Hero (title + short desc + TA badge)
 *  Photo gallery grid
 *  Trust strip
 *  Meta bar (starts / duration / available / price)
 *  Two-column: tab content | Bokun calendar widget
 *  Good To Know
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
// Bokun sometimes returns text fields as multilingual arrays
// e.g. ['EN' => 'Hello', 'IS' => 'Halló']. This safely extracts
// a plain string from whatever shape the field comes in.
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

// ── Extract extended fields from raw activity ──────────────────

// Full description — try every known Bokun key
$description = wp_kses_post( $bti_str(
    $activity['description']
    ?? $activity['fullDescription']
    ?? $activity['body']
    ?? $activity['content']
    ?? $activity['longDescription']
    ?? $activity['activityDescription']
    ?? $tour['description']
    ?? ''
) );

// Short intro shown in hero — also used as description fallback
$short_desc = wp_strip_all_tags( $bti_str(
    $activity['excerpt']
    ?? $activity['shortDescription']
    ?? $activity['teaser']
    ?? $activity['summary']
    ?? ''
) );

// If full description is empty, use short description as fallback
if ( ! $description && $short_desc ) {
    $description = nl2br( esc_html( $short_desc ) );
}

// Highlights: may be array of strings or array of objects
$highlights_raw = $activity['highlights'] ?? $activity['highlight'] ?? [];
if ( is_string( $highlights_raw ) ) {
    $highlights_raw = array_filter( array_map( 'trim', explode( "\n", $highlights_raw ) ) );
}

// Included / Excluded
$inclusions_raw = $activity['inclusions'] ?? $activity['included'] ?? $activity['includedItems'] ?? [];
$exclusions_raw = $activity['exclusions'] ?? $activity['excluded'] ?? $activity['excludedItems'] ?? [];
// Sometimes these are HTML strings, sometimes arrays of objects
$inclusions_html = is_array( $inclusions_raw )
    ? ( ! empty( $inclusions_raw ) ? '<ul>' . implode( '', array_map( fn($i) => '<li>' . wp_kses_post( is_array($i) ? ($i['title'] ?? '') : (string) $i ) . '</li>', $inclusions_raw ) ) . '</ul>' : '' )
    : wp_kses_post( $bti_str( $inclusions_raw ) );
$exclusions_html = is_array( $exclusions_raw )
    ? ( ! empty( $exclusions_raw ) ? '<ul>' . implode( '', array_map( fn($i) => '<li>' . wp_kses_post( is_array($i) ? ($i['title'] ?? '') : (string) $i ) . '</li>', $exclusions_raw ) ) . '</ul>' : '' )
    : wp_kses_post( $bti_str( $exclusions_raw ) );

// Price info text
$price_info = wp_kses_post( $bti_str(
    $activity['priceInfo'] ?? $activity['pricingInfo'] ?? $activity['additionalInfo'] ?? ''
) );

// Duration
$duration = $tour['duration'] ?: '';

// Season / availability
$season = '';
if ( ! empty( $activity['seasonalAvailability'] ) ) {
    $season = wp_strip_all_tags( $bti_str( $activity['seasonalAvailability'] ) );
} elseif ( ! empty( $activity['availabilityType'] ) ) {
    $season = ucwords( strtolower( $bti_str( $activity['availabilityType'] ) ) );
} else {
    $season = __( 'All year', 'bti-travel' );
}

// Departure / start info
$start_info = '';
if ( ! empty( $activity['departurePoint'] ) ) {
    $dp         = $activity['departurePoint'];
    $start_info = is_array( $dp ) ? ( $dp['title'] ?? $dp['name'] ?? $bti_str( $dp ) ) : (string) $dp;
}
if ( ! $start_info ) $start_info = $tour['location'] ?: '';

// Price display
$price_display = '';
if ( $tour['price'] ) {
    $price_display = 'ISK ' . $tour['price'];
    // Show range if maxPrice exists
    $max_obj = $activity['highestPrice'] ?? $activity['toPrice'] ?? [];
    $max_amt = (float) ( $max_obj['amount'] ?? $max_obj['value'] ?? 0 );
    if ( $max_amt > 0 && number_format( $max_amt, 0, '.', ',' ) !== $tour['price'] ) {
        $price_display .= ' – ISK ' . number_format( $max_amt, 0, '.', ',' );
    }
}

// Rating
$rating  = $tour['rating'];
$reviews = $tour['reviews'];

// ── Build photo list ───────────────────────────────────────────
$all_photos = [];
if ( ! empty( $activity['photos'] ) ) {
    foreach ( $activity['photos'] as $photo ) {
        $large = $photo['largeUrl'] ?? $photo['originalUrl'] ?? '';
        if ( ! $large && ! empty( $photo['derived'] ) ) {
            foreach ( $photo['derived'] as $d ) {
                if ( ( $d['name'] ?? '' ) === 'large' ) { $large = $d['url'] ?? $d['cleanUrl'] ?? ''; break; }
            }
            if ( ! $large ) $large = $photo['derived'][0]['url'] ?? $photo['derived'][0]['cleanUrl'] ?? '';
        }
        $thumb = $photo['thumbnailUrl'] ?? $photo['smallUrl'] ?? '';
        if ( ! $thumb && ! empty( $photo['derived'] ) ) {
            foreach ( $photo['derived'] as $d ) {
                if ( in_array( $d['name'] ?? '', [ 'thumbnail', 'small' ], true ) ) { $thumb = $d['url'] ?? ''; break; }
            }
        }
        if ( $large ) {
            $all_photos[] = [ 'src' => $large, 'thumb' => $thumb ?: $large, 'alt' => wp_strip_all_tags( $photo['title'] ?? $tour['title'] ) ];
        }
    }
}
if ( empty( $all_photos ) && $tour['image_url'] ) {
    $all_photos[] = [ 'src' => $tour['image_url'], 'thumb' => $tour['image_url'], 'alt' => $tour['title'] ];
}

$gallery_json  = wp_json_encode( $all_photos );
$total_photos  = count( $all_photos );
$hidden_photos = max( 0, $total_photos - 5 ); // show 5, rest behind overlay

// ── Bokun Booking widget URL ───────────────────────────────────
// No partialView=1: the full Bokun booking flow runs inside the
// iframe so cart navigation is handled natively by Bokun's own JS.
$calendar_url = $channel_uuid
    ? sprintf(
        'https://widgets.bokun.io/online-sales/%s/experience/%d',
        $channel_uuid,
        $activity_id
      )
    : '';

get_header();

// ── Admin debug panel (only logged-in admins see this) ─────────
if ( current_user_can( 'manage_options' ) ) :
    $debug_keys = array_keys( $activity );
    $desc_preview = [
        'description'      => substr( (string) ( $activity['description']      ?? '—' ), 0, 150 ),
        'shortDescription' => substr( (string) ( $activity['shortDescription'] ?? '—' ), 0, 150 ),
        'excerpt'          => substr( (string) ( $activity['excerpt']          ?? '—' ), 0, 150 ),
        'body'             => substr( (string) ( $activity['body']             ?? '—' ), 0, 150 ),
    ];
    ?>
    <details style="background:#1d2327;color:#a7aaad;padding:1rem 1.5rem;font-size:0.72rem;font-family:monospace;line-height:1.6;margin:0;">
        <summary style="cursor:pointer;color:#72aee6;font-weight:700;">⚙ Admin Debug — Activity #<?php echo $activity_id; ?> (click to expand)</summary>
        <p><strong style="color:#fff;">channel_uuid:</strong> <?php echo esc_html( $channel_uuid ?: '(empty — widget will not load)' ); ?></p>
        <p><strong style="color:#fff;">calendar_url:</strong> <?php echo esc_html( $calendar_url ?: '(empty)' ); ?></p>
        <p><strong style="color:#fff;">description:</strong> <?php echo esc_html( $description ?: '(empty)' ); ?></p>
        <p><strong style="color:#fff;">short_desc:</strong> <?php echo esc_html( $short_desc ?: '(empty)' ); ?></p>
        <p><strong style="color:#fff;">Activity keys:</strong> <?php echo esc_html( implode( ', ', $debug_keys ) ); ?></p>
        <p><strong style="color:#fff;">Desc field previews:</strong></p>
        <?php foreach ( $desc_preview as $k => $v ) : ?>
            <p style="margin:0 0 .25rem;">&nbsp;&nbsp;<em><?php echo esc_html( $k ); ?></em>: <?php echo esc_html( $v ); ?></p>
        <?php endforeach; ?>
    </details>
<?php endif;
?>

<!-- ── Back bar ────────────────────────────────────────────────── -->
<div class="tpv-topbar">
    <div class="container">
        <a href="javascript:history.back()" class="tpv-topbar__back">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <?php esc_html_e( 'Back', 'bti-travel' ); ?>
        </a>
        <nav class="tpv-topbar__breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bti-travel' ); ?></a>
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
            <a href="<?php echo esc_url( home_url( '/private-tours' ) ); ?>"><?php esc_html_e( 'Private Tours', 'bti-travel' ); ?></a>
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
            <span><?php echo esc_html( $tour['title'] ); ?></span>
        </nav>
    </div>
</div>

<!-- ── Hero ────────────────────────────────────────────────────── -->
<section class="tpv-hero">
    <?php if ( ! empty( $all_photos[0]['src'] ) ) : ?>
        <img src="<?php echo esc_url( $all_photos[0]['src'] ); ?>" alt="<?php echo esc_attr( $tour['title'] ); ?>" class="tpv-hero__bg" loading="eager">
    <?php endif; ?>
    <div class="tpv-hero__overlay"></div>
    <div class="tpv-hero__inner container">
        <div class="tpv-hero__text">
            <?php if ( $tour['badge'] ) : ?>
                <span class="tpv-hero__badge"><?php echo esc_html( $tour['badge'] ); ?></span>
            <?php endif; ?>
            <h1 class="tpv-hero__title"><?php echo esc_html( $tour['title'] ); ?></h1>
            <?php if ( $short_desc ) : ?>
                <p class="tpv-hero__desc"><?php echo esc_html( $short_desc ); ?></p>
            <?php endif; ?>
            <?php if ( $rating > 0 ) : ?>
                <div class="tpv-hero__rating">
                    <span class="tpv-hero__stars">
                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                            <i class="bi bi-star<?php echo $i <= round( $rating ) ? '-fill' : ''; ?>" aria-hidden="true"></i>
                        <?php endfor; ?>
                    </span>
                    <span class="tpv-hero__rating-val"><?php echo number_format( $rating, 1 ); ?></span>
                    <?php if ( $reviews > 0 ) : ?>
                        <span class="tpv-hero__reviews">(<?php echo number_format( $reviews ); ?> <?php esc_html_e( 'reviews', 'bti-travel' ); ?>)</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php /* TripAdvisor badge */ ?>
        <?php
        $ta_rating = get_field( 'ta_rating', get_the_ID() ) ?: 5;
        $ta_count  = get_field( 'ta_review_count', get_the_ID() );
        $ta_url    = get_field( 'ta_profile_url', get_the_ID() );
        ?>
        <div class="tpv-hero__ta">
            <div class="tpv-hero__ta-badge">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/footer-travellerchoice.svg' ); ?>"
                     alt="TripAdvisor Travellers' Choice" width="72" loading="lazy">
                <div class="tpv-hero__ta-info">
                    <div class="tpv-hero__ta-stars">
                        <?php for ( $i = 0; $i < 5; $i++ ) : ?>
                            <span class="tpv-hero__ta-dot"></span>
                        <?php endfor; ?>
                    </div>
                    <?php if ( $ta_count ) : ?>
                        <span class="tpv-hero__ta-count"><?php echo esc_html( number_format( $ta_count ) . ' ' . __( 'reviews', 'bti-travel' ) ); ?></span>
                    <?php endif; ?>
                    <?php if ( $ta_url ) : ?>
                        <a href="<?php echo esc_url( $ta_url ); ?>" class="tpv-hero__ta-link" target="_blank" rel="noopener">
                            <?php esc_html_e( 'See on TripAdvisor', 'bti-travel' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Photo gallery grid ───────────────────────────────────────── -->
<!-- <?php if ( $total_photos > 0 ) : ?>
<div class="tpv-gallery container" id="tpv-gallery" data-gallery="<?php echo esc_attr( $gallery_json ); ?>">
    <div class="tpv-gallery__grid">

        <?php /* Main photo — spans full height */ ?>
        <div class="tpv-gallery__main">
            <button class="tour-gallery__trigger" data-index="0" aria-label="<?php esc_attr_e( 'View photo gallery', 'bti-travel' ); ?>">
                <img src="<?php echo esc_url( $all_photos[0]['src'] ); ?>"
                     alt="<?php echo esc_attr( $all_photos[0]['alt'] ); ?>" loading="eager">
            </button>
        </div>

        <?php /* 4 thumbnails in 2×2 */ ?>
        <?php for ( $i = 1; $i <= 4 && $i < $total_photos; $i++ ) :
            $is_last  = ( $i === 4 );
            $has_more = $is_last && $hidden_photos > 0;
        ?>
            <div class="tpv-gallery__thumb">
                <button class="tour-gallery__trigger" data-index="<?php echo $i; ?>"
                        aria-label="<?php echo $has_more ? esc_attr( sprintf( __( 'View all %d photos', 'bti-travel' ), $total_photos ) ) : esc_attr__( 'View photo', 'bti-travel' ); ?>">
                    <img src="<?php echo esc_url( $all_photos[ $i ]['thumb'] ); ?>"
                         alt="<?php echo esc_attr( $all_photos[ $i ]['alt'] ); ?>" loading="lazy">
                    <?php if ( $has_more ) : ?>
                        <span class="tpv-gallery__more" aria-hidden="true">+<?php echo $hidden_photos; ?></span>
                    <?php endif; ?>
                </button>
            </div>
        <?php endfor; ?>

    </div>
</div>
<?php endif; ?> -->

<!-- ── Trust strip ─────────────────────────────────────────────── -->
<!-- <div class="tpv-trust">
    <div class="container">
        <span class="tpv-trust__item"><i class="bi bi-credit-card" aria-hidden="true"></i><?php esc_html_e( 'Fast & Secure Payments', 'bti-travel' ); ?></span>
        <span class="tpv-trust__item"><i class="bi bi-tag-fill" aria-hidden="true"></i><?php esc_html_e( 'Best Price Guarantee', 'bti-travel' ); ?></span>
        <span class="tpv-trust__item"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i><?php esc_html_e( 'Flexible Cancellation', 'bti-travel' ); ?></span>
        <span class="tpv-trust__item"><i class="bi bi-person-check-fill" aria-hidden="true"></i><?php esc_html_e( 'Professional Guide', 'bti-travel' ); ?></span>
    </div>
</div> -->

<!-- ── Meta bar ────────────────────────────────────────────────── -->
<!-- <div class="tpv-meta">
    <div class="container">
        <?php if ( $start_info ) : ?>
            <div class="tpv-meta__item">
                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                <div>
                    <span class="tpv-meta__label"><?php esc_html_e( 'Tour starts', 'bti-travel' ); ?></span>
                    <span class="tpv-meta__value"><?php echo esc_html( $start_info ); ?></span>
                </div>
            </div>
        <?php endif; ?>
        <?php if ( $duration ) : ?>
            <div class="tpv-meta__item">
                <i class="bi bi-clock" aria-hidden="true"></i>
                <div>
                    <span class="tpv-meta__label"><?php esc_html_e( 'Duration', 'bti-travel' ); ?></span>
                    <span class="tpv-meta__value"><?php echo esc_html( $duration ); ?></span>
                </div>
            </div>
        <?php endif; ?>
        <?php if ( $season ) : ?>
            <div class="tpv-meta__item">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                <div>
                    <span class="tpv-meta__label"><?php esc_html_e( 'Available', 'bti-travel' ); ?></span>
                    <span class="tpv-meta__value"><?php echo esc_html( $season ); ?></span>
                </div>
            </div>
        <?php endif; ?>
        <?php if ( $price_display ) : ?>
            <div class="tpv-meta__item">
                <i class="bi bi-tag" aria-hidden="true"></i>
                <div>
                    <span class="tpv-meta__label"><?php esc_html_e( 'Price', 'bti-travel' ); ?></span>
                    <span class="tpv-meta__value tpv-meta__value--price">
                        <?php esc_html_e( 'From', 'bti-travel' ); ?> <?php echo esc_html( $price_display ); ?>
                    </span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div> -->

<!-- ── Description tabs + Booking Calendar ───────────────────── -->
<section class="tpv-content section-pad">
    <div class="container">

        <?php if ( $channel_uuid && $activity_id ) : ?>
            <!-- Bokun official widget embed.
                 BokunWidgetsLoader.js wires up the iframe + all postMessage
                 handlers so photo gallery, Go to Cart, and checkout work. -->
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

    </div><!-- /.container -->
</section>

<?php
get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/tripadvisor' );
get_footer();
