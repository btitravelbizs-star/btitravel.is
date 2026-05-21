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
<article class="tour-card <?php echo esc_attr( $extra_classes ); ?>">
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
                <svg class="tour-card__rating-logo" xmlns="http://www.w3.org/2000/svg"
                     width="16" height="10" viewBox="0 0 16 10" fill="none"
                     role="img" aria-label="Tripadvisor">
                    <path d="M5.41872 5.78902C5.41872 6.5516 4.78344 7.16985 4 7.16985C3.21656 7.16985 2.58128 6.5516 2.58128 5.78902C2.58128 5.02657 3.21656 4.40819 4 4.40819C4.78344 4.40819 5.41872 5.02657 5.41872 5.78902ZM11.9965 4.40819C11.213 4.40819 10.5778 5.02657 10.5778 5.78902C10.5778 6.5516 11.213 7.16985 11.9965 7.16985C12.7799 7.16985 13.4152 6.5516 13.4152 5.78902C13.4149 5.02693 12.7803 4.40902 11.9972 4.40867L11.9965 4.40819ZM15.9965 5.78902C15.9965 7.93788 14.205 9.68009 11.9965 9.68009C10.9891 9.68179 10.0184 9.31174 9.28029 8.64453L8 10L6.71922 8.64299C5.98108 9.31091 5.0101 9.68149 4.00219 9.67997C1.79528 9.67997 0.00438289 7.93788 0.00438289 5.78891C0.00360169 5.24758 0.119207 4.71209 0.343767 4.21685C0.568328 3.7216 0.896876 3.27756 1.30829 2.91326L0 1.52793H2.90683C5.98253 -0.50931 10.025 -0.50931 13.1007 1.52793H16L14.6918 2.91326C15.1034 3.27751 15.4321 3.72154 15.6568 4.21681C15.8815 4.71208 15.9972 5.24763 15.9965 5.78902ZM6.70656 5.78902C6.70656 4.33485 5.49518 3.15568 4.00097 3.15568C2.50677 3.15568 1.29539 4.33485 1.29539 5.78902C1.29539 7.2432 2.50677 8.42237 4.00097 8.42237C5.49518 8.42237 6.70644 7.2432 6.70656 5.78902ZM11.0022 1.85768C10.0507 1.47191 9.03022 1.27329 7.99951 1.27329C6.96881 1.27329 5.9483 1.47191 4.99687 1.85768C6.70498 2.49394 8 3.98022 8 5.71319C8 3.98034 9.29466 2.49394 11.0022 1.85768ZM14.7028 5.78891C14.7028 4.33461 13.4914 3.15557 11.9972 3.15557C10.503 3.15557 9.29162 4.3345 9.29162 5.78891C9.29162 7.24308 10.503 8.42225 11.9972 8.42225C13.4914 8.42225 14.7028 7.24308 14.7028 5.78891Z" fill="currentColor"/>
                </svg>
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
