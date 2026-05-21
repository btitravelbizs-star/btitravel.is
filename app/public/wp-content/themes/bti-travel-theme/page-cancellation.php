<?php
/**
 * Template Name: Cancellation Policy
 * Template Post Type: page
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section p-0 p-xl-5">
    <div class="container p-4 p-xl-0">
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
