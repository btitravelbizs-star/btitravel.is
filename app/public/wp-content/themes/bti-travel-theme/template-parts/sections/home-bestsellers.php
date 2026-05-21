<?php
/**
 * Template Part: Homepage Bestsellers Section
 *
 * Renders the two-column header + 3-card Bokun grid used on the homepage.
 * Pulls cards from a Bokun Product List option key.
 *
 * Args:
 *   'list_option'   string  Option key holding a Bokun Product List ID.
 *   'section_id'    string  HTML id for the <section>.
 *   'limit'         int     Max cards to show (default 3).
 *   'heading_top'   string  First line of the section heading (e.g. 'Our Bestsellers').
 *   'heading_main'  string  Second line of the section heading (e.g. 'Private Tours').
 *   'description'   array   List of paragraph strings for the aside text block.
 *   'view_all_url'  string  Destination for the "View all tours" link.
 *   'view_all_text' string  Link label (default 'View all tours').
 *   'tagline_top'   string  First line of the tagline (optional).
 *   'tagline_bot'   string  Second line of the tagline (optional).
 */

$list_option  = (string) ( $args['list_option']  ?? '' );
$section_id   = (string) ( $args['section_id']   ?? 'home-bestsellers' );
$limit        = (int)    ( $args['limit']        ?? 3 );
$heading_top  = (string) ( $args['heading_top']  ?? __( 'Our Bestsellers', 'bti-travel' ) );
$heading_main = (string) ( $args['heading_main'] ?? '' );
$description  = (array)  ( $args['description']  ?? [] );
$view_all_url = (string) ( $args['view_all_url'] ?? home_url( '/tours' ) );
$view_all_txt = (string) ( $args['view_all_text'] ?? __( 'View all tours', 'bti-travel' ) );
$tagline_top  = (string) ( $args['tagline_top']  ?? '' );
$tagline_bot  = (string) ( $args['tagline_bot']  ?? '' );

$list_id     = $list_option ? (int) get_option( $list_option, 0 ) : 0;
$bokun_tours = $list_id ? bti_get_bokun_product_list( $list_id ) : [];
if ( $limit > 0 && count( $bokun_tours ) > $limit ) {
    $bokun_tours = array_slice( $bokun_tours, 0, $limit );
}

if ( empty( $bokun_tours ) ) {
    return;
}
?>

<section class="home-bestsellers py-3 p-xl-0 p-xxl-5" id="<?php echo esc_attr( $section_id ); ?>">
    <div class="container-fluid p-0 p-xl-5">
        <!-- ── Two-column section header ── -->
        <div class="home-bestsellers__header p-4 pb-xl-5 js-reveal">
            <div class="row align-items-center p-0 m-0">
                <div class="col-12 col-lg-6 p-0">
                    <h2 class="section-title private-tours__heading m-xl-0">
                        <?php echo esc_html( $heading_top ); ?><?php if ( $heading_main ) : ?><br><?php echo esc_html( $heading_main ); ?><?php endif; ?>
                    </h2>
                </div>
                <div class="col-12 col-lg-6 p-0">
                    <?php foreach ( $description as $para ) : ?>
                        <p><?php echo esc_html( $para ); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="home-bestsellers__body js-reveal">
            <div class="container-fluid text-center p-0 m-0">
                <div class="row align-items-end p-0 m-0">
                    <div class="col-12 col-lg-9 p-0 m-0">
                        <div class="tours-grid">
                            <?php foreach ( $bokun_tours as $tour ) :
                                get_template_part( 'template-parts/components/tour-card', null, [ 'tour' => $tour ] );
                            endforeach; ?>
                        </div>
                    </div>

                    <div class="col-12 col-lg-3 p-4 pt-xl-0 ps-xl-4">
                        <div class="private-tours__cta">
                            <?php if ( 'minibus-bestsellers' === $section_id ) :
                                $images_uri = get_stylesheet_directory_uri() . '/images';
                            ?>
                                <div class="private-tours__partners">
                                    <img class="private-tours__partners-badge"
                                            src="<?php echo esc_url( bti_webp_url( $images_uri . '/operated-trusted-partners.png' ) ); ?>"
                                            alt="<?php esc_attr_e( 'Operated by our trusted local partner', 'bti-travel' ); ?>" loading="lazy" decoding="async" />
                                    <div class="private-tours__partners-logos">
                                        <img src="<?php echo esc_url( $images_uri . '/troll-is-logo.svg' ); ?>"
                                                alt="<?php esc_attr_e( 'Troll.is', 'bti-travel' ); ?>" loading="lazy" decoding="async" />
                                        <img src="<?php echo esc_url( $images_uri . '/eastwest-logo.svg' ); ?>"
                                                alt="<?php esc_attr_e( 'East West', 'bti-travel' ); ?>" loading="lazy" decoding="async" />
                                    </div>
                                </div>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( $view_all_url ); ?>" class="view-all-link private-tours__view-all">
                                <span class="private-tours__view-all-icon">
                                    <i class="bi bi-arrow-up-right"></i>
                                </span>
                                <span class="private-tours__view-all-label"><?php echo esc_html( $view_all_txt ); ?></span>
                            </a>
                            <?php if ( $tagline_top || $tagline_bot ) : ?>
                                <span class="private-tours__cta-divider" aria-hidden="true"></span>
                                <p class="private-tours__tagline">
                                    <?php if ( $tagline_top ) : ?><?php echo esc_html( $tagline_top ); ?><?php endif; ?>
                                    <?php if ( $tagline_top && $tagline_bot ) : ?><br><?php endif; ?>
                                    <?php if ( $tagline_bot ) : ?><?php echo esc_html( $tagline_bot ); ?><?php endif; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="trust-badges p-4 p-xl-0">
                <div class="badge-item">
                    <i class="bi bi-shield-check"></i>
                    <?php esc_html_e( 'Best Price Guarantee  ', 'bti-travel' ); ?>
                </div>
                <div class="badge-item">
                    <i class="bi bi-tag"></i>
                    <?php esc_html_e( 'Easy Booking', 'bti-travel' ); ?>
                </div>
                <div class="badge-item">
                    <i class="bi bi-credit-card"></i>
                    <?php esc_html_e( 'Flexible Cancellation', 'bti-travel' ); ?>
                </div>
            </div>
        </div>
    </div>
</section>
