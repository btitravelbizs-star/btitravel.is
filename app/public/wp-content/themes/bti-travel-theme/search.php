<?php
/**
 * Search Results Template
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">

        <div class="section__header">
            <h1>
                <?php
                printf(
                    /* translators: %s: search query */
                    esc_html__( 'Search Results for: "%s"', 'bti-travel' ),
                    '<span>' . get_search_query() . '</span>'
                );
                ?>
            </h1>
        </div>

        <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search&hellip;', 'bti-travel' ); ?>">
            <button type="submit" class="btn btn--primary"><?php esc_html_e( 'Search', 'bti-travel' ); ?></button>
        </form>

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
                            <span><?php echo esc_html( ucfirst( get_post_type() ) ); ?></span>
                            <span>&#128197; <?php echo esc_html( get_the_date() ); ?></span>
                        </div>
                        <h2 class="card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p class="card__excerpt"><?php the_excerpt(); ?></p>
                        <div class="card__footer">
                            <a href="<?php the_permalink(); ?>" class="btn btn--outline"><?php esc_html_e( 'View', 'bti-travel' ); ?></a>
                        </div>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>

            <?php bti_travel_pagination(); ?>

        <?php else : ?>
            <p class="text-center text-muted">
                <?php esc_html_e( 'No results found. Try different keywords or browse our destinations.', 'bti-travel' ); ?>
            </p>
            <div class="text-center" style="margin-top:2rem;">
                <a href="<?php echo esc_url( home_url( '/destinations' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'Browse Destinations', 'bti-travel' ); ?></a>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
