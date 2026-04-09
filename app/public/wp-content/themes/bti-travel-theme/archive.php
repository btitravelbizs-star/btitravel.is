<?php
/**
 * Archive Template (categories, dates, authors)
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">

        <div class="section__header">
            <?php the_archive_title( '<h1>', '</h1>' ); ?>
            <?php the_archive_description( '<p>', '</p>' ); ?>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="posts-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                    <div class="card__image">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'bti-card', [ 'alt' => get_the_title() ] ); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                    <div class="card__body">
                        <div class="card__meta">
                            <span>&#128197; <?php echo esc_html( get_the_date() ); ?></span>
                        </div>
                        <h2 class="card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p class="card__excerpt"><?php the_excerpt(); ?></p>
                        <div class="card__footer">
                            <a href="<?php the_permalink(); ?>" class="btn btn--outline"><?php esc_html_e( 'Read More', 'bti-travel' ); ?></a>
                        </div>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>

            <?php bti_travel_pagination(); ?>

        <?php else : ?>
            <p class="text-center text-muted"><?php esc_html_e( 'Nothing found here.', 'bti-travel' ); ?></p>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
