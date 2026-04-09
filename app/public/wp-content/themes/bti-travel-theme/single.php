<?php
/**
 * Single Post Template
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>

            <?php if ( has_post_thumbnail() ) : ?>
            <div class="single-hero" style="margin-bottom:3rem;">
                <?php the_post_thumbnail( 'bti-hero', [ 'alt' => get_the_title() ] ); ?>
                <div class="single-hero__overlay">
                    <h1><?php the_title(); ?></h1>
                </div>
            </div>
            <?php else : ?>
            <h1 style="margin-bottom:2rem;"><?php the_title(); ?></h1>
            <?php endif; ?>

            <div class="content-sidebar-wrap">
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header" style="margin-bottom:1.5rem;">
                        <div class="entry-meta" style="display:flex;gap:1.5rem;flex-wrap:wrap;color:var(--color-muted);font-size:.9rem;">
                            <span>&#128197; <?php echo esc_html( get_the_date() ); ?></span>
                            <span>&#128100; <?php esc_html_e( 'By', 'bti-travel' ); ?> <?php the_author(); ?></span>
                            <?php $cats = get_the_category(); if ( $cats ) : ?>
                            <span>&#128196; <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a></span>
                            <?php endif; ?>
                        </div>
                    </header>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <footer class="entry-footer" style="margin-top:3rem;padding-top:1.5rem;border-top:1px solid var(--color-border);">
                        <?php the_tags( '<div style="font-size:.9rem;color:var(--color-muted);">Tags: ', ', ', '</div>' ); ?>
                    </footer>
                </article>

                <?php get_sidebar(); ?>
            </div>

            <?php
            the_post_navigation( [
                'prev_text' => '&larr; %title',
                'next_text' => '%title &rarr;',
            ] );

            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
            ?>

        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
