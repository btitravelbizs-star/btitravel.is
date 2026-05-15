<?php
/**
 * Template Name: Terms and Conditions
 * Template Post Type: page
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'legal-page' ); ?>>
            <header class="entry-header" style="margin-bottom:2rem;">
                <h1><?php the_title(); ?></h1>
            </header>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
