<?php
/**
 * Tour Card component.
 *
 * Expects $args['tour'] — a normalized tour array with keys:
 *   image_url, title, location, duration, next_available,
 *   rating, currency, price, booking_url
 *
 * Optional: $args['extra_classes'] — string of additional classes for <article>.
 */

if ( empty( $args['tour'] ) || ! is_array( $args['tour'] ) ) {
    return;
}

$tour = wp_parse_args( $args['tour'], [
    'image_url'      => '',
    'title'          => '',
    'location'       => '',
    'duration'       => '',
    'next_available' => '',
    'rating'         => 0,
    'currency'       => 'ISK',
    'price'          => '',
    'booking_url'    => '',
    'badge'          => '',
    'keywords'       => [],
] );

$badges = ! empty( $tour['keywords'] ) ? (array) $tour['keywords'] : ( $tour['badge'] ? [ $tour['badge'] ] : [] );

$extra_classes = isset( $args['extra_classes'] ) ? ' ' . trim( $args['extra_classes'] ) : '';
$booking_url   = $tour['booking_url'] ?: home_url( '/tours' );

// Tag the link with the current category context so the product page
// can render the correct breadcrumb parent (e.g. Mini Bus Day Tours).
$bti_path_to_cat = [
    '/private-tours'      => 'private-tour',
    '/tailor-made-tours'  => 'tailor-made',
    '/mini-bus-day-tours' => 'mini-bus-day',
    '/northern-lights'    => 'northern-lights',
    '/private-airport-transfer'   => 'private-airport-transfer',
];
$bti_current_path = '/' . trim( wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$bti_from_cat     = $bti_path_to_cat[ $bti_current_path ] ?? '';
if ( $bti_from_cat ) {
    $booking_url = add_query_arg( 'from', $bti_from_cat, $booking_url );
}
$rating        = (float) ( $tour['rating'] > 0 ? $tour['rating'] : 5.0 );
$full_stars    = (int) floor( $rating );
$has_half      = ( $rating - $full_stars ) >= 0.5;
$images_uri    = get_template_directory_uri() . '/images';
?>
<article class="tour-card js-reveal<?php echo esc_attr( $extra_classes ); ?>">
    <div class="tour-card__bg">
        <?php if ( ! empty( $tour['image_url'] ) ) : ?>
            <img src="<?php echo esc_url( $tour['image_url'] ); ?>"
                 alt="<?php echo esc_attr( $tour['title'] ); ?>"
                 loading="lazy">
        <?php else : ?>
            <div class="placeholder" style="background:linear-gradient(135deg,#0B2A3A,#0B3D2E);"></div>
        <?php endif; ?>
    </div>

    <a class="tour-card__link"
       href="<?php echo esc_url( $booking_url ); ?>"
       aria-label="<?php echo esc_attr( sprintf( __( 'View %s', 'bti-travel' ), $tour['title'] ) ); ?>"
       tabindex="-1"></a>

    <div class="tour-card__content">
        <div class="tour-card__top">
            <?php if ( ! empty( $badges ) ) : ?>
                <div class="tour-card__badges">
                    <?php foreach ( $badges as $b ) : ?>
                        <span class="tour-card__badge"><?php echo esc_html( $b ); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h3 class="tour-card__title">
                <a href="<?php echo esc_url( $booking_url ); ?>">
                    <?php echo esc_html( $tour['title'] ); ?>
                </a>
            </h3>

            <?php if ( ! empty( $tour['location'] ) ) : ?>
                <p class="tour-card__location">
                    <i class="bi bi-person-walking"></i>
                    <?php echo esc_html( sprintf( __( 'From %s', 'bti-travel' ), $tour['location'] ) ); ?>
                </p>
            <?php endif; ?>

            <div class="tour-card__rating">
                <img class="tour-card__rating-logo"
                     src="<?php echo esc_url( $images_uri . '/review-mini-tripadvisory.svg' ); ?>"
                     alt="Tripadvisor" width="16" height="10" loading="lazy">
                <span class="tour-card__rating-score"><?php echo esc_html( number_format( $rating, 1 ) ); ?></span>
                <span class="tour-card__rating-stars" aria-label="<?php echo esc_attr( sprintf( __( '%s out of 5 stars', 'bti-travel' ), number_format( $rating, 1 ) ) ); ?>">
                    <?php for ( $i = 0; $i < $full_stars; $i++ ) : ?>
                        <img src="<?php echo esc_url( $images_uri . '/bi-star-fill.svg' ); ?>" alt="" width="14" height="14" loading="lazy">
                    <?php endfor; ?>
                    <?php if ( $has_half ) : ?>
                        <img src="<?php echo esc_url( $images_uri . '/bi-star-half.svg' ); ?>" alt="" width="14" height="14" loading="lazy">
                    <?php endif; ?>
                </span>
            </div>
        </div>

        <div class="tour-card__panel">
            <div class="tour-card__panel-row">
                <span>
                    <i class="bi bi-calendar"></i>
                    <?php echo esc_html( $tour['next_available'] ?: __( 'All Year', 'bti-travel' ) ); ?>
                </span>
                <?php if ( ! empty( $tour['duration'] ) ) : ?>
                    <span>
                        <i class="bi bi-clock"></i>
                        <?php echo esc_html( $tour['duration'] ); ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="tour-card__footer">
                <div class="tour-card__price">
                    <?php if ( ! empty( $tour['price'] ) ) : ?>
                        <i class="bi bi-tags"></i>
                        <strong><?php echo esc_html( $tour['currency'] ); ?></strong> <?php echo esc_html( $tour['price'] ); ?>
                    <?php else : ?>
                        <strong><?php esc_html_e( 'Contact us', 'bti-travel' ); ?></strong>
                    <?php endif; ?>
                </div>
                <a href="<?php echo esc_url( $booking_url ); ?>" class="tour-card__btn">
                    <span class="label"><?php esc_html_e( 'Book Now', 'bti-travel' ); ?></span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</article>
