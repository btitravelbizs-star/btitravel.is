<?php
/**
 * Template Name: Tailor-Made Tours
 * Template Post Type: page
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
get_template_part( 'template-parts/sections/hero-static' );

// ── Page content fields (ACF) ────────────────────────────────
$tmt_welcome     = get_field( 'tmt_welcome_heading' )    ?: 'WELCOME, THIS IS WHERE WE TAILOR MAKE YOUR DREAMS.';
$tmt_d_heading   = get_field( 'tmt_design_heading' )     ?: 'Design your dream tour with us!';
$tmt_d_intro     = get_field( 'tmt_design_intro' )       ?: 'If you put experience above all this is the place for you.';
$tmt_d_body      = get_field( 'tmt_design_body' );
$tmt_p_heading   = get_field( 'tmt_partners_heading' )   ?: 'Trusted Travel Partners for Your Journey';
$tmt_b_intro     = get_field( 'tmt_brochure_intro' )     ?: 'Check out our full Expedition Camp for Large Groups brochure here';
$tmt_b_file      = get_field( 'tmt_brochure_file' );
$tmt_form_head   = get_field( 'tmt_form_heading' )       ?: 'Craft your bespoke adventure!';
$tmt_form_to     = get_field( 'tmt_form_recipient' )     ?: 'info@btitravel.is';

$img_uri = get_template_directory_uri() . '/images';
$tel_url = 'tel:+3547896355';
$faq_url = home_url( '/faq' );
$bus_url = home_url( '/reykjavik-bus-stops-where-can-i-find-them-and-which-one-to-choose-for-my-tour-pickup/' );
$mailto  = 'mailto:' . $tmt_form_to . '?subject=' . rawurlencode( 'Tailor-Made Tour Enquiry' );

// Google Apps Script Web App endpoint (Sheet logger).
$tmt_form_endpoint = 'https://script.google.com/macros/s/AKfycbx5l8zjMeJhDFg5WeNk3udlkMUZMoYcjy-qONKYmcCq3XKy3oTZ9qxkG5m7L1LUdb4/exec';
?>

<!-- ============================================================
     TAILOR-MADE TOURS — WELCOME + GALLERY
     ============================================================ -->
<section class="tmt-welcome section-pad">
    <div class="container-fluid px-0 py-4 p-xxl-5">
        <h2 class="tmt-welcome__heading p-4 p-xxl-5"><?php echo esc_html( $tmt_welcome ); ?></h2>
    </div>

    <?php
    get_template_part(
        'template-parts/sections/welcome-gallery',
        null,
        [ 'folder' => 'Tailor-Made Tours Gallery' ]
    );
    ?>
</section>

<!-- ── Trust strip ─────────────────────────────────────────────── -->
<section class="tmt-trust-wrap section-pad p-xxl-5">
    <div class="container-fluid px-4 pt-5 pb-0 px-xxl-5 pt-xxl-5">
        <div class="tpv-trust py-3">
            <div class="container-fluid px-3 px-xl-5">
                <span class="tpv-trust__item"><i class="bi bi-shield-check" aria-hidden="true"></i><?php esc_html_e( 'Fast & Secure Payments', 'bti-travel' ); ?></span>
                <span class="tpv-trust__item"><i class="bi bi-tag" aria-hidden="true"></i><?php esc_html_e( 'Best Price Guarantee', 'bti-travel' ); ?></span>
                <span class="tpv-trust__item"><i class="bi bi-credit-card" aria-hidden="true"></i><?php esc_html_e( 'Flexible Cancellation', 'bti-travel' ); ?></span>
                <span class="tpv-trust__item"><i class="bi bi-person-check" aria-hidden="true"></i><?php esc_html_e( 'Professional Guide', 'bti-travel' ); ?></span>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     TAILOR-MADE TOURS — BODY (left content + right form/cards)
     ============================================================ -->
<section class="tmt-body section-pad px-xxl-5">
    <div class="container-fluid p-4 p-xl-5">
        <div class="row">

            <!-- ── Left column: copy + partners + brochure ──────── -->
            <div class="col-12 col-lg-6 pe-xl-5 tmt-body__left">
                <h2 class="tmt-body__heading"><?php echo esc_html( $tmt_d_heading ); ?></h2>

                <?php if ( $tmt_d_intro ) : ?>
                    <p class="tmt-body__lead"><?php echo esc_html( $tmt_d_intro ); ?></p>
                <?php endif; ?>

                <?php if ( $tmt_d_body ) : ?>
                    <div class="tmt-body__copy pb-xxl-4">
                        <?php echo wp_kses_post( $tmt_d_body ); ?>
                    </div>
                <?php endif; ?>

                <hr class="tmt-divider my-5" />

                <!-- Trusted Travel Partners -->
                <div class="tmt-partners py-xxl-4">
                    <h3 class="tmt-partners__heading"><?php echo esc_html( $tmt_p_heading ); ?></h3>
                    <ul class="tmt-partners__logos">
                        <li>
                            <img class="partners-bti-travel" src="<?php echo esc_url( $img_uri . '/logo-BTItravel-green-text.png' ); ?>"
                                 alt="<?php esc_attr_e( 'Back to Iceland Travel', 'bti-travel' ); ?>" loading="lazy">
                        </li>
                        <li>
                            <img class="partners-polaris-journeys" src="<?php echo esc_url( $img_uri . '/logo-polaris-journeys.webp' ); ?>"
                                 alt="<?php esc_attr_e( 'Polaris Journeys', 'bti-travel' ); ?>" loading="lazy">
                        </li>
                        <li>
                            <img class="partners-bobby-cars" src="<?php echo esc_url( $img_uri . '/logo-bobby_cars.png' ); ?>"
                                 alt="<?php esc_attr_e( 'Bobby Cars', 'bti-travel' ); ?>" loading="lazy">
                        </li>
                    </ul>
                </div>

                <!-- Brochure download -->
                <?php if ( $tmt_b_file && ! empty( $tmt_b_file['url'] ) ) :
                    $b_url   = $tmt_b_file['url'];
                    $b_title = $tmt_b_file['filename'] ?? basename( $b_url );
                ?>
               <hr class="tmt-divider my-5" />

               <p class="tmt-brochure__intro pt-xxl-4">
                    <?php
                    // Bold "Large Groups" for visual emphasis (matches design).
                    $b_intro = esc_html( $tmt_b_intro );
                    echo str_replace( 'Large Groups', '<strong>Large Groups</strong>', $b_intro );
                    ?>
               </p>

               <a class="tmt-brochure" href="<?php echo esc_url( $b_url ); ?>" target="_blank" rel="noopener">
                    <span class="tmt-brochure__icon">
                         <img src="<?php echo esc_url( $img_uri . '/pdf-document.svg' ); ?>" alt="" aria-hidden="true" loading="lazy" decoding="async">
                    </span>
                    <span class="tmt-brochure__name"><?php echo esc_html( $b_title ); ?></span>
                    <span class="tmt-brochure__action">
                         <?php esc_html_e( 'DOWNLOAD', 'bti-travel' ); ?>
                         <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </span>
               </a>
                <?php endif; ?>
            </div>

            <!-- ── Right column: form + tip cards ───────────────── -->
            <div class="col-12 col-lg-6 pt-5 pt-xl-0 ps-xxl-5 tmt-body__right">
                <div class="tmt-form-card">
                    <hr class="tmt-form-head-border">

                    <h3 class="tmt-form-card__heading"><?php echo esc_html( $tmt_form_head ); ?></h3>

                    <form class="tmt-form"
                          data-tmt-form
                          data-endpoint="<?php echo esc_url( $tmt_form_endpoint ); ?>"
                          method="POST"
                          novalidate>
                    <?php $today = current_time( 'Y-m-d' ); ?>
                        <div class="tmt-form__field">
                            <label for="tmt-name"><?php esc_html_e( 'Name', 'bti-travel' ); ?></label>
                            <input type="text" id="tmt-name" name="name" autocomplete="name" aria-describedby="tmt-name-error">
                            <span class="tmt-form__error" id="tmt-name-error" role="alert"></span>
                        </div>
                        <div class="tmt-form__field">
                            <label for="tmt-phone"><?php esc_html_e( 'Phone', 'bti-travel' ); ?></label>
                            <input type="tel"
                                   id="tmt-phone"
                                   name="phone"
                                   autocomplete="tel"
                                   inputmode="numeric"
                                   pattern="[0-9]*"
                                   maxlength="20"
                                   aria-describedby="tmt-phone-error">
                            <span class="tmt-form__error" id="tmt-phone-error" role="alert"></span>
                        </div>
                        <div class="tmt-form__field">
                            <label for="tmt-email">
                                <?php esc_html_e( 'Email', 'bti-travel' ); ?>
                                <span class="tmt-form__req" aria-hidden="true">*</span>
                            </label>
                            <input type="email" id="tmt-email" name="email" autocomplete="email" required aria-describedby="tmt-email-error">
                            <span class="tmt-form__error" id="tmt-email-error" role="alert"></span>
                        </div>
                        <div class="tmt-form__field">
                            <label for="tmt-when"><?php esc_html_e( 'When', 'bti-travel' ); ?></label>
                            <input type="date"
                                   id="tmt-when"
                                   name="when"
                                   min="<?php echo esc_attr( $today ); ?>"
                                   aria-describedby="tmt-when-error">
                            <span class="tmt-form__error" id="tmt-when-error" role="alert"></span>
                        </div>
                        <div class="tmt-form__field">
                            <label for="tmt-passengers"><?php esc_html_e( 'Passengers', 'bti-travel' ); ?></label>
                            <input type="number" id="tmt-passengers" name="passengers" min="1" inputmode="numeric" aria-describedby="tmt-passengers-error">
                            <span class="tmt-form__error" id="tmt-passengers-error" role="alert"></span>
                        </div>
                        <div class="tmt-form__field">
                            <label for="tmt-message"><?php esc_html_e( 'Message', 'bti-travel' ); ?></label>
                            <textarea id="tmt-message" name="message" rows="4" aria-describedby="tmt-message-error"></textarea>
                            <span class="tmt-form__error" id="tmt-message-error" role="alert"></span>
                        </div>

                        <!-- Honeypot (kept hidden from real users) -->
                        <div class="tmt-form__hp" aria-hidden="true">
                            <label>Website</label>
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <input type="hidden" name="page" value="<?php echo esc_attr( get_permalink() ); ?>">
                        <input type="hidden" name="recipient" value="<?php echo esc_attr( $tmt_form_to ); ?>">

                        <button type="submit" class="tmt-form__submit">
                            <?php esc_html_e( 'Submit', 'bti-travel' ); ?>
                        </button>

                        <p class="tmt-form__status" role="status" aria-live="polite"></p>
                    </form>
                </div>

                <!-- Booking + private + bus stops cards (reused from page-tour-product) -->
                <div class="row g-3 tmt-tips">
                    <div class="col-12 col-md-6">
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

                    <div class="col-12 col-md-6">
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

                    <div class="col-12">
                        <div class="tour-tips__card tour-tips__card--accent">
                            <div class="tour-tips__icon">
                                <img src="<?php echo esc_url( $img_uri . '/good-to-know/icon-free-pickup.svg' ); ?>"
                                     alt="" aria-hidden="true" loading="lazy">
                            </div>
                            <div class="tour-tips__body">
                                <h3 class="tour-tips__card-title"><?php esc_html_e( 'Private Tour', 'bti-travel' ); ?></h3>
                                <p>
                                    <?php esc_html_e(
                                        'It means there will be only you and your group on the bus with our driver/guide. We can customize this tour for you within the estimated time, free of charge. Of course, we can make it longer, just keep in mind it will cost a little more. Please send us an email',
                                        'bti-travel'
                                    ); ?>
                                    <a class="tour-tips__email" href="<?php echo esc_url( $mailto ); ?>"><?php echo esc_html( $tmt_form_to ); ?></a>
                                    <?php esc_html_e( 'to make this tour truly yours!', 'bti-travel' ); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="tour-tips__card tour-tips__card--accent">
                            <div class="tour-tips__icon">
                                <img src="<?php echo esc_url( $img_uri . '/good-to-know/icon_48_bus.svg' ); ?>"
                                     alt="" aria-hidden="true" loading="lazy">
                            </div>
                            <div class="tour-tips__body">
                                <h3 class="tour-tips__card-title"><?php esc_html_e( 'Bus Stops', 'bti-travel' ); ?></h3>
                                <p>
                                    <?php esc_html_e(
                                        'NOTE: Some accommodation is in a bus free zone that requires guests to wait at a certain BUS STOP#. Map of Bus Stops.',
                                        'bti-travel'
                                    ); ?>
                                </p>
                                <a class="tour-tips__btn" href="<?php echo esc_url( $bus_url ); ?>">
                                    <?php esc_html_e( 'Read More', 'bti-travel' ); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div><!-- /.tmt-tips -->
            </div><!-- /.col right -->

        </div>
    </div>
</section>

<?php
get_template_part( 'template-parts/sections/tripadvisor' );
get_footer();
