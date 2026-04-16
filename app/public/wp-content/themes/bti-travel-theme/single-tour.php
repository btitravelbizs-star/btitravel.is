<?php
/**
 * Single Tour Template
 */
get_header();

while ( have_posts() ) : the_post();

// ── ACF fields ─────────────────────────────────────────────────
$bokun_id    = get_field( 'tour_bokun_id' );
$gallery     = get_field( 'tour_gallery' );   // ACF gallery (optional)
$start_info  = get_field( 'tour_start_info' );
$season      = get_field( 'tour_season' );
$price_range = get_field( 'tour_price_range' );
$tab_overview    = get_field( 'tour_tab_overview' );
$tab_highlights  = get_field( 'tour_tab_highlights' );
$tab_includes    = get_field( 'tour_tab_includes' );
$tab_excludes    = get_field( 'tour_tab_excludes' );
$tab_price_info  = get_field( 'tour_tab_price_info' );

// Channel UUID for booking widget
$channel_uuid = get_option( 'bti_bokun_channel_uuid', '' );

// ── Build photo list for gallery lightbox ──────────────────────
// Priority: Bokun API photos → ACF gallery → featured image
$all_photos = [];

// 1. Try Bokun API (cached via transient — no extra HTTP cost on repeat views)
if ( $bokun_id ) {
    $api = new BTI_Bokun_API();
    if ( $api->is_configured() ) {
        $activity = $api->get_activity( (int) $bokun_id );
        if ( ! empty( $activity['photos'] ) ) {
            foreach ( $activity['photos'] as $photo ) {
                // Large URL
                $large = $photo['largeUrl'] ?? $photo['originalUrl'] ?? '';
                if ( ! $large && ! empty( $photo['derived'] ) ) {
                    foreach ( $photo['derived'] as $d ) {
                        if ( ( $d['name'] ?? '' ) === 'large' ) {
                            $large = $d['url'] ?? $d['cleanUrl'] ?? '';
                            break;
                        }
                    }
                    if ( ! $large ) {
                        $large = $photo['derived'][0]['url'] ?? $photo['derived'][0]['cleanUrl'] ?? '';
                    }
                }
                // Thumbnail URL
                $thumb = $photo['thumbnailUrl'] ?? $photo['smallUrl'] ?? '';
                if ( ! $thumb && ! empty( $photo['derived'] ) ) {
                    foreach ( $photo['derived'] as $d ) {
                        if ( in_array( $d['name'] ?? '', [ 'thumbnail', 'small' ], true ) ) {
                            $thumb = $d['url'] ?? $d['cleanUrl'] ?? '';
                            break;
                        }
                    }
                }
                if ( $large ) {
                    $all_photos[] = [
                        'src'   => $large,
                        'thumb' => $thumb ?: $large,
                        'alt'   => wp_strip_all_tags( $photo['title'] ?? get_the_title() ),
                    ];
                }
            }
        }
        // Also try keyPhoto / primaryPhoto if photos[] was empty
        if ( empty( $all_photos ) ) {
            $normalised = BTI_Bokun_API::normalise_activity( $activity ?? [] );
            if ( ! empty( $normalised['image_url'] ) ) {
                $all_photos[] = [
                    'src'   => $normalised['image_url'],
                    'thumb' => $normalised['image_url'],
                    'alt'   => get_the_title(),
                ];
            }
        }
    }
}

// 2. Fall back to ACF gallery
if ( empty( $all_photos ) && ! empty( $gallery ) ) {
    foreach ( $gallery as $img ) {
        $all_photos[] = [
            'src'   => $img['url'],
            'thumb' => $img['sizes']['thumbnail'] ?? $img['url'],
            'alt'   => $img['alt'],
        ];
    }
}

// 3. Fall back to featured image
if ( empty( $all_photos ) && has_post_thumbnail() ) {
    $tid = get_post_thumbnail_id();
    $all_photos[] = [
        'src'   => wp_get_attachment_image_url( $tid, 'full' ),
        'thumb' => wp_get_attachment_image_url( $tid, 'thumbnail' ),
        'alt'   => get_the_title(),
    ];
}

$gallery_json  = wp_json_encode( $all_photos );
$total_photos  = count( $all_photos );
// First 3 used in the visible grid; rest accessible via lightbox
$hero_photo    = $all_photos[0] ?? null;
$thumb1_photo  = $all_photos[1] ?? null;
$thumb2_photo  = $all_photos[2] ?? null;
?>

<!-- ── Hero ────────────────────────────────────────────────────── -->
<div class="page-hero">
    <?php if ( has_post_thumbnail() ) : ?>
        <?php the_post_thumbnail( 'bti-hero', [ 'class' => 'page-hero__img', 'alt' => esc_attr( get_the_title() ) ] ); ?>
    <?php elseif ( $hero_photo ) : ?>
        <img
            src="<?php echo esc_url( $hero_photo['src'] ); ?>"
            alt="<?php echo esc_attr( $hero_photo['alt'] ); ?>"
            class="page-hero__img"
            loading="eager"
        >
    <?php endif; ?>
    <div class="page-hero__overlay"></div>
    <div class="page-hero__inner container">
        <div class="page-hero__content">
            <span class="page-hero__eyebrow"><?php esc_html_e( 'Private Tour', 'bti-travel' ); ?></span>
            <h1 class="page-hero__title"><?php the_title(); ?></h1>
        </div>
        <?php if ( $total_photos > 0 ) : ?>
            <button
                class="page-hero__gallery-btn tour-gallery__trigger"
                data-index="0"
                data-gallery-global="tour-gallery"
                aria-label="<?php esc_attr_e( 'View all photos', 'bti-travel' ); ?>"
            >
                <i class="bi bi-images" aria-hidden="true"></i>
                <?php echo esc_html( sprintf(
                    _n( 'View %d photo', 'View all %d photos', $total_photos, 'bti-travel' ),
                    $total_photos
                ) ); ?>
            </button>
        <?php endif; ?>
    </div>
</div>

<?php bti_travel_breadcrumbs(); ?>

<!-- ── Gallery grid ────────────────────────────────────────────── -->
<?php if ( $total_photos > 0 ) : ?>
<div class="tour-gallery container" id="tour-gallery" data-gallery="<?php echo esc_attr( $gallery_json ); ?>">
    <div class="tour-gallery__grid">

        <!-- Main photo (index 0) -->
        <div class="tour-gallery__main">
            <button class="tour-gallery__trigger" data-index="0" aria-label="<?php esc_attr_e( 'View photo gallery', 'bti-travel' ); ?>">
                <img
                    src="<?php echo esc_url( $hero_photo['src'] ); ?>"
                    alt="<?php echo esc_attr( $hero_photo['alt'] ); ?>"
                    loading="eager"
                >
            </button>
        </div>

        <?php if ( $thumb1_photo ) : ?>
        <!-- Thumb 1 (index 1) -->
        <div class="tour-gallery__thumb">
            <button class="tour-gallery__trigger" data-index="1" aria-label="<?php esc_attr_e( 'View photo gallery', 'bti-travel' ); ?>">
                <img
                    src="<?php echo esc_url( $thumb1_photo['thumb'] ); ?>"
                    alt="<?php echo esc_attr( $thumb1_photo['alt'] ); ?>"
                    loading="lazy"
                >
            </button>
        </div>
        <?php endif; ?>

        <?php if ( $thumb2_photo ) : ?>
        <!-- Thumb 2 (index 2) — "+N more" overlay when gallery has more than 3 photos -->
        <div class="tour-gallery__thumb">
            <button class="tour-gallery__trigger" data-index="2" aria-label="<?php esc_attr_e( 'View all photos', 'bti-travel' ); ?>">
                <img
                    src="<?php echo esc_url( $thumb2_photo['thumb'] ); ?>"
                    alt="<?php echo esc_attr( $thumb2_photo['alt'] ); ?>"
                    loading="lazy"
                >
                <?php if ( $total_photos > 3 ) : ?>
                    <span class="tour-gallery__more-overlay" aria-hidden="true">
                        +<?php echo $total_photos - 3; ?> more
                    </span>
                <?php endif; ?>
            </button>
        </div>
        <?php endif; ?>

    </div>
</div>
<?php endif; ?>

<!-- ── Trust strip ─────────────────────────────────────────────── -->
<div class="tour-trust-strip">
    <div class="container">
        <div class="tour-trust-strip__inner">
            <span class="tour-trust-strip__item">
                <i class="bi bi-shield-check" aria-hidden="true"></i>
                <?php esc_html_e( 'Free cancellation', 'bti-travel' ); ?>
            </span>
            <span class="tour-trust-strip__item">
                <i class="bi bi-credit-card" aria-hidden="true"></i>
                <?php esc_html_e( 'Secure payment', 'bti-travel' ); ?>
            </span>
            <span class="tour-trust-strip__item">
                <i class="bi bi-person-check" aria-hidden="true"></i>
                <?php esc_html_e( 'Expert local guides', 'bti-travel' ); ?>
            </span>
            <span class="tour-trust-strip__item">
                <i class="bi bi-star-fill" aria-hidden="true"></i>
                <?php esc_html_e( '5-star rated', 'bti-travel' ); ?>
            </span>
        </div>
    </div>
</div>

<!-- ── Meta bar ────────────────────────────────────────────────── -->
<div class="tour-meta-bar">
    <div class="container">
        <div class="tour-meta-bar__inner">
            <?php if ( $start_info ) : ?>
                <div class="tour-meta-bar__item">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                    <div>
                        <span class="tour-meta-bar__label"><?php esc_html_e( 'Starts', 'bti-travel' ); ?></span>
                        <span class="tour-meta-bar__value"><?php echo esc_html( $start_info ); ?></span>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ( $season ) : ?>
                <div class="tour-meta-bar__item">
                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                    <div>
                        <span class="tour-meta-bar__label"><?php esc_html_e( 'Season', 'bti-travel' ); ?></span>
                        <span class="tour-meta-bar__value"><?php echo esc_html( $season ); ?></span>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ( $price_range ) : ?>
                <div class="tour-meta-bar__item">
                    <i class="bi bi-tag-fill" aria-hidden="true"></i>
                    <div>
                        <span class="tour-meta-bar__label"><?php esc_html_e( 'Price', 'bti-travel' ); ?></span>
                        <span class="tour-meta-bar__value"><?php echo esc_html( $price_range ); ?></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Main content + booking sidebar ─────────────────────────── -->
<section class="tour-content section-pad">
    <div class="container">
        <div class="tour-content__inner">

            <!-- Left: tabs -->
            <div class="tour-content__main">

                <!-- Tab nav -->
                <div class="tour-tabs" role="tablist">
                    <?php
                    $tabs = [
                        'overview'   => __( 'Overview', 'bti-travel' ),
                        'highlights' => __( 'Highlights', 'bti-travel' ),
                        'includes'   => __( "What's Included", 'bti-travel' ),
                        'excludes'   => __( 'Not Included', 'bti-travel' ),
                        'price-info' => __( 'Price Info', 'bti-travel' ),
                    ];
                    $first = true;
                    foreach ( $tabs as $slug => $label ) :
                        $field_val = ${'tab_' . str_replace( '-', '_', $slug )};
                        if ( ! $field_val && $slug !== 'overview' ) continue;
                    ?>
                        <button
                            class="tour-tabs__btn<?php echo $first ? ' active' : ''; ?>"
                            data-tab="<?php echo esc_attr( $slug ); ?>"
                            role="tab"
                            aria-selected="<?php echo $first ? 'true' : 'false'; ?>"
                            aria-controls="tab-<?php echo esc_attr( $slug ); ?>"
                        >
                            <?php echo esc_html( $label ); ?>
                        </button>
                    <?php $first = false; endforeach; ?>
                </div>

                <!-- Tab panels -->
                <div class="tour-tabs__panels">

                    <div id="tab-overview" class="tour-tabs__panel active" role="tabpanel">
                        <?php if ( $tab_overview ) : ?>
                            <?php echo wp_kses_post( $tab_overview ); ?>
                        <?php else : ?>
                            <div class="entry-content">
                                <?php the_content(); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ( $tab_highlights ) : ?>
                        <div id="tab-highlights" class="tour-tabs__panel" role="tabpanel" hidden>
                            <?php echo wp_kses_post( $tab_highlights ); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $tab_includes ) : ?>
                        <div id="tab-includes" class="tour-tabs__panel" role="tabpanel" hidden>
                            <?php echo wp_kses_post( $tab_includes ); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $tab_excludes ) : ?>
                        <div id="tab-excludes" class="tour-tabs__panel" role="tabpanel" hidden>
                            <?php echo wp_kses_post( $tab_excludes ); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $tab_price_info ) : ?>
                        <div id="tab-price-info" class="tour-tabs__panel" role="tabpanel" hidden>
                            <?php echo wp_kses_post( $tab_price_info ); ?>
                        </div>
                    <?php endif; ?>

                </div>

            </div>

            <!-- Right: booking sidebar -->
            <aside class="tour-content__sidebar">
                <div class="booking-widget">

                    <?php if ( $price_range ) : ?>
                        <div class="booking-widget__price">
                            <?php echo esc_html( $price_range ); ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    $product_url = $bokun_id ? bti_tour_product_url( (int) $bokun_id, $channel_uuid ) : '';
                    if ( $product_url ) : ?>
                        <a href="<?php echo esc_url( $product_url ); ?>" class="btn btn-primary w-100 booking-widget__book-btn">
                            <i class="bi bi-calendar-check" aria-hidden="true"></i>
                            <?php esc_html_e( 'Check Availability & Book', 'bti-travel' ); ?>
                        </a>
                    <?php else : ?>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary w-100">
                            <?php esc_html_e( 'Enquire About This Tour', 'bti-travel' ); ?>
                        </a>
                    <?php endif; ?>

                    <ul class="booking-widget__features">
                        <li><i class="bi bi-shield-check" aria-hidden="true"></i> <?php esc_html_e( 'Free cancellation', 'bti-travel' ); ?></li>
                        <li><i class="bi bi-credit-card" aria-hidden="true"></i> <?php esc_html_e( 'Secure payment', 'bti-travel' ); ?></li>
                        <li><i class="bi bi-headset" aria-hidden="true"></i> <?php esc_html_e( '24/7 customer support', 'bti-travel' ); ?></li>
                        <li><i class="bi bi-people" aria-hidden="true"></i> <?php esc_html_e( 'Small group experience', 'bti-travel' ); ?></li>
                    </ul>

                </div>
            </aside>

        </div>
    </div>
</section>

<?php
get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/footer-gallery' );
get_template_part( 'template-parts/sections/tripadvisor' );

endwhile;

get_footer();
