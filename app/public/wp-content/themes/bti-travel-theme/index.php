<?php
/**
 * Main template – Blog / Post archive fallback
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">

        <?php if ( is_home() && ! is_front_page() ) : ?>
            <div class="section__header">
                <h1><?php esc_html_e( 'Travel Blog', 'bti-travel' ); ?></h1>
                <p><?php esc_html_e( 'Stories, guides, and tips from around the world.', 'bti-travel' ); ?></p>
            </div>
        <?php endif; ?>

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
                        <div class="card__meta entry-meta">
                            <span>&#128197; <?php echo esc_html( get_the_date() ); ?></span>
                            <span>&#128100; <?php the_author(); ?></span>
                        </div>
                        <h2 class="card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p class="card__excerpt"><?php the_excerpt(); ?></p>
                        <div class="card__footer">
                            <a href="<?php the_permalink(); ?>" class="btn btn--outline">
                                <?php esc_html_e( 'Read More', 'bti-travel' ); ?>
                            </a>
                        </div>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>

            <?php bti_travel_pagination(); ?>

        <?php else : ?>
            <p class="text-center text-muted"><?php esc_html_e( 'No posts found.', 'bti-travel' ); ?></p>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
