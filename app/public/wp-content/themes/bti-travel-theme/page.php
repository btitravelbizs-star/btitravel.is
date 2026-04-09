<?php
/**
 * Default Page Template
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header" style="margin-bottom:2rem;">
                <h1><?php the_title(); ?></h1>
            </header>
            <?php if ( has_post_thumbnail() ) : ?>
            <div style="margin-bottom:2rem;border-radius:var(--radius-lg);overflow:hidden;">
                <?php the_post_thumbnail( 'bti-hero', [ 'alt' => get_the_title(), 'style' => 'width:100%;height:400px;object-fit:cover;' ] ); ?>
            </div>
            <?php endif; ?>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
