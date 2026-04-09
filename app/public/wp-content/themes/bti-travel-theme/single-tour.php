<?php
/**
 * Single Tour Template
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary">
    <?php while ( have_posts() ) : the_post(); ?>

        <?php if ( has_post_thumbnail() ) : ?>
        <div class="single-hero">
            <?php the_post_thumbnail( 'bti-hero', [ 'alt' => get_the_title() ] ); ?>
            <div class="single-hero__overlay">
                <h1><?php the_title(); ?></h1>
            </div>
        </div>
        <?php endif; ?>

        <div class="section">
            <div class="container">
                <div class="content-sidebar-wrap">

                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>

                    <!-- Tour Details Sidebar -->
                    <aside>
                        <div style="background:var(--color-light);border-radius:var(--radius-lg);padding:2rem;position:sticky;top:100px;">
                            <h3><?php esc_html_e( 'Tour Details', 'bti-travel' ); ?></h3>

                            <?php
                            $price    = get_post_meta( get_the_ID(), '_tour_price', true );
                            $duration = get_post_meta( get_the_ID(), '_tour_duration', true );
                            $location = get_post_meta( get_the_ID(), '_tour_location', true );
                            $group    = get_post_meta( get_the_ID(), '_tour_group_size', true );
                            ?>

                            <?php if ( $price ) : ?>
                            <div style="margin-bottom:1.5rem;">
                                <div style="font-size:2rem;font-weight:700;color:var(--color-primary);">
                                    $<?php echo esc_html( number_format( (float) $price, 0 ) ); ?>
                                </div>
                                <div style="font-size:.85rem;color:var(--color-muted);"><?php esc_html_e( 'per person', 'bti-travel' ); ?></div>
                            </div>
                            <?php endif; ?>

                            <ul style="border-top:1px solid var(--color-border);padding-top:1.25rem;">
                                <?php if ( $duration ) : ?>
                                <li style="display:flex;justify-content:space-between;padding:.6rem 0;border-bottom:1px solid var(--color-border);">
                                    <span><?php esc_html_e( 'Duration', 'bti-travel' ); ?></span>
                                    <strong><?php echo esc_html( $duration ); ?></strong>
                                </li>
                                <?php endif; ?>
                                <?php if ( $location ) : ?>
                                <li style="display:flex;justify-content:space-between;padding:.6rem 0;border-bottom:1px solid var(--color-border);">
                                    <span><?php esc_html_e( 'Location', 'bti-travel' ); ?></span>
                                    <strong><?php echo esc_html( $location ); ?></strong>
                                </li>
                                <?php endif; ?>
                                <?php if ( $group ) : ?>
                                <li style="display:flex;justify-content:space-between;padding:.6rem 0;">
                                    <span><?php esc_html_e( 'Group Size', 'bti-travel' ); ?></span>
                                    <strong><?php echo esc_html( $group ); ?></strong>
                                </li>
                                <?php endif; ?>
                            </ul>

                            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary" style="width:100%;justify-content:center;margin-top:1.5rem;">
                                <?php esc_html_e( 'Book This Tour', 'bti-travel' ); ?>
                            </a>
                        </div>
                    </aside>

                </div>
            </div>
        </div>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
