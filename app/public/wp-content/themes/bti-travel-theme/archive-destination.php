<?php
/**
 * Destinations Archive Template
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">

        <div class="section__header">
            <h1><?php esc_html_e( 'Destinations', 'bti-travel' ); ?></h1>
            <p><?php esc_html_e( 'Explore our curated collection of extraordinary places around the world.', 'bti-travel' ); ?></p>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="grid grid--3">
                <?php while ( have_posts() ) : the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="destination-tile">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'bti-tile', [ 'alt' => get_the_title() ] ); ?>
                    <?php else : ?>
                        <div style="background:linear-gradient(135deg,#0057a8,#0088cc);width:100%;height:100%;"></div>
                    <?php endif; ?>
                    <div class="destination-tile__overlay">
                        <div class="destination-tile__name"><?php the_title(); ?></div>
                        <div class="destination-tile__count"><?php the_excerpt(); ?></div>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>

            <?php bti_travel_pagination(); ?>

        <?php else : ?>
            <p class="text-center text-muted"><?php esc_html_e( 'No destinations found yet.', 'bti-travel' ); ?></p>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
