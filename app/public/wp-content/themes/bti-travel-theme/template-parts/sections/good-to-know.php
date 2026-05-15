<?php
/**
 * Section: Good To Know
 * Used on all Main Pages.
 *
 * ACF Fields (registered in inc/acf-fields.php):
 *   gtk_heading  — Text      (default: "Good to Know")
 *   gtk_items    — Repeater
 *     ├── gtk_icon   — Image (returns array)
 *     ├── gtk_title  — Text
 *     └── gtk_body   — Textarea
 */

$heading = get_field( 'gtk_heading' ) ?: __( 'Good to Know', 'bti-travel' );
$items   = get_field( 'gtk_items' );

// Default cards used whenever no ACF items are set (e.g. tour product page).
if ( ! $items ) {
    $gtk_uri = get_template_directory_uri() . '/images/good-to-know';
    $items   = [
        [
            'gtk_icon'  => [ 'url' => $gtk_uri . '/icon-local-expert-guides.svg', 'alt' => 'Local Expert Guides' ],
            'gtk_title' => __( 'Local Expert Guides', 'bti-travel' ),
            'gtk_body'  => __( 'Our driver-guides are locals — passionate, knowledgeable, and ready to share hidden gems and stories that make Iceland unforgettable.', 'bti-travel' ),
        ],
        [
            'gtk_icon'  => [ 'url' => $gtk_uri . '/icon-flexible-itineraries.svg', 'alt' => 'Flexible Itineraries' ],
            'gtk_title' => __( 'Flexible Itineraries', 'bti-travel' ),
            'gtk_body'  => __( "Want to stop at a waterfall or take a few extra minutes at a scenic viewpoint? We're flexible and ready to adapt the tour to your pace and interests.", 'bti-travel' ),
        ],
        [
            'gtk_icon'  => [ 'url' => $gtk_uri . '/icon-luxury-vehicles.svg', 'alt' => 'Luxury Vehicles' ],
            'gtk_title' => __( 'Luxury Vehicles', 'bti-travel' ),
            'gtk_body'  => __( 'Travel in style and comfort in our fleet: Mercedes V-Class, Mercedes Sprinter (up to 18 seats), or rugged 4×4s like the Land Rover Defender or Chevrolet Suburban.', 'bti-travel' ),
        ],
        [
            'gtk_icon'  => [ 'url' => $gtk_uri . '/icon-free-pickup.svg', 'alt' => 'Free Pickup' ],
            'gtk_title' => __( 'Free Pickup', 'bti-travel' ),
            'gtk_body'  => __( 'Free pickup/drop off service is in the capital area of Reykjavík.', 'bti-travel' ),
        ],
        [
            'gtk_icon'  => [ 'url' => $gtk_uri . '/icon-baby-seats.svg', 'alt' => 'Baby Seats' ],
            'gtk_title' => __( 'Baby Seats', 'bti-travel' ),
            'gtk_body'  => __( 'Babyseats or booster seats provided for free. Please contact us: info@btitravel.is', 'bti-travel' ),
        ],
        [
            'gtk_icon'  => [ 'url' => $gtk_uri . '/icon-customer-service.svg', 'alt' => '24/7 Customer Service' ],
            'gtk_title' => __( '24/7 Customer Service', 'bti-travel' ),
            'gtk_body'  => __( 'Our customer service team is available 24/7 to assist you!', 'bti-travel' ),
        ],
    ];
}
?>
<section class="good-to-know js-reveal">
    <div class="good-to-know__inner">
        <h2 class="good-to-know__heading mb-xxl-5"><?php echo esc_html( $heading ); ?></h2>
        <div class="good-to-know__grid">
            <?php foreach ( $items as $item ) :
                $icon = $item['gtk_icon'] ?? null;
            ?>
            <div class="good-to-know__item">
                <?php if ( $icon ) : ?>
                    <div class="good-to-know__icon">
                        <img src="<?php echo esc_url( $icon['url'] ); ?>"
                             alt="<?php echo esc_attr( $icon['alt'] ?? '' ); ?>"
                             width="48" height="48" loading="lazy">
                    </div>
                <?php endif; ?>
                <div class="good-to-know__text">
                    <h3 class="good-to-know__title"><?php echo esc_html( $item['gtk_title'] ?? '' ); ?></h3>
                    <p class="good-to-know__body"><?php echo esc_html( $item['gtk_body'] ?? '' ); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
