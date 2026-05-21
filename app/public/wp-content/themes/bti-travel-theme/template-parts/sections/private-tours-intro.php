<?php
/**
 * Template Part: Private Tours — Intro Section
 *
 * Two-column intro specific to the Private Tours page.
 * Falls back to ACF page-intro fields when present, otherwise uses
 * the design defaults shown in the brief.
 */

$images_uri = get_template_directory_uri() . '/images';

$heading   = get_field( 'intro_heading' ) ?: __( 'Starring: You, Guide, Minibus and Iceland', 'bti-travel' );
$body      = get_field( 'intro_body' );
$image     = get_field( 'intro_image' );
$image_url = $image['url'] ?? bti_webp_url( $images_uri . '/private-tour-body-image.jpg' );
$image_alt = $image['alt'] ?? __( 'Private Tours Tailored', 'bti-travel' );

$cta_label = get_field( 'intro_cta_label' ) ?: __( 'Tailor-made Tours', 'bti-travel' );
$cta_url   = get_field( 'intro_cta_url' )   ?: home_url( '/tailor-made-tours' );

$card_title = __( 'Private Tours Tailored', 'bti-travel' );
?>

<section class="pt-intro">
    <div class="pt-intro__inner">

        <div class="pt-intro__text">
            <!-- <h2 class="pt-intro__heading"><?php echo esc_html( $heading ); ?></h2>

            <?php if ( $body ) : ?>
                <div class="pt-intro__body">
                    <?php echo wp_kses_post( $body ); ?>
                </div>
            <?php else : ?>
                <div class="pt-intro__body">
                    <p><strong><?php esc_html_e( 'Private Tours are an excellent way to discover Iceland, we do not believe that one way is better than another, it all comes down to preference. Iceland has magic to offer everyone, if one allows it.', 'bti-travel' ); ?></strong></p>
                    <p><?php esc_html_e( 'Our private tours offer late-model premium vehicles, and expert local driver-guides who are knowledgeable in culture, history and savvy adventure. Our packages range from our beautiful window products, these tours are off-the-shelf and ready to go. These experiences can be booked directly below and offer a fantastic way to discover Iceland. If you prefer something more personalized, feel free to contact us to design a tour tailored to your specific interests.', 'bti-travel' ); ?></p>
                    <p><?php esc_html_e( 'We promise to do our very best to facilitate your experience in a way that leaves you with memories that you will never forget, pictures that speak a thousand words and an impression of our "Almost" Arctic Circle Island in the North Atlantic that will bring you Back To Iceland.', 'bti-travel' ); ?></p>
                    <p><?php esc_html_e( 'Travel safe, sound and on your own schedule, for tailored tours reach out and set up a quick consultation with us, we will entrust you with our advice to align with your vision of your trip.', 'bti-travel' ); ?></p>
                </div>
            <?php endif; ?> -->
        </div>

        <div class="pt-intro__media" style="background-image:url('<?php echo esc_url( $image_url ); ?>');" role="img" aria-label="<?php echo esc_attr( $image_alt ); ?>">
            <span class="pt-intro__media-overlay" aria-hidden="true"></span>

            <div class="pt-intro__ta">
                <img class="pt-intro__ta-logo"
                     src="<?php echo esc_url( $images_uri . '/travellerchoice-white-mini.svg' ); ?>"
                     alt="<?php esc_attr_e( "Tripadvisor Travelers' Choice", 'bti-travel' ); ?>"
                     width="40" height="40" loading="lazy">
                <div class="pt-intro__ta-text">
                    <span class="pt-intro__ta-title"><?php esc_html_e( "Tripadvisor Travelers' Choice Awards", 'bti-travel' ); ?></span>
                    <span class="pt-intro__ta-sub"><?php esc_html_e( 'Best of the best in Iceland: 2016 - 2025', 'bti-travel' ); ?></span>
                    <span class="pt-intro__ta-rating">
                        <strong>4.9</strong>
                        <img src="<?php echo esc_url( $images_uri . '/review-mini-tripadvisory.svg' ); ?>"
                             alt="" width="64" height="12" aria-hidden="true" loading="lazy" decoding="async">
                    </span>
                </div>
            </div>

            <div class="pt-intro__media-footer">
                <h3 class="pt-intro__card-title"><?php echo esc_html( $card_title ); ?></h3>
                <a href="<?php echo esc_url( $cta_url ); ?>" class="pt-intro__cta">
                    <span><?php echo esc_html( $cta_label ); ?></span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

    </div>
</section>
