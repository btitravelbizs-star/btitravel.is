<?php
/**
 * Tours Archive Template
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">

        <div class="section__header">
            <h1><?php esc_html_e( 'All Tours', 'bti-travel' ); ?></h1>
            <p><?php esc_html_e( 'Browse our complete collection of handcrafted travel experiences.', 'bti-travel' ); ?></p>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="grid grid--3">
                <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
                    <div class="card__image">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'bti-card', [ 'alt' => get_the_title() ] ); ?>
                            </a>
                        <?php else : ?>
                            <div style="background:linear-gradient(135deg,#0057a8,#0088cc);height:100%;display:flex;align-items:center;justify-content:center;">
                                <span style="font-size:3rem;">&#127758;</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card__body">
                        <div class="card__meta">
                            <span>&#128197; <?php echo esc_html( get_post_meta( get_the_ID(), '_tour_duration', true ) ?: '—' ); ?></span>
                            <span>&#128205; <?php echo esc_html( get_post_meta( get_the_ID(), '_tour_location', true ) ?: '—' ); ?></span>
                        </div>
                        <h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p class="card__excerpt"><?php the_excerpt(); ?></p>
                        <div class="card__footer">
                            <div class="card__price">
                                <?php
                                $price = get_post_meta( get_the_ID(), '_tour_price', true );
                                echo $price ? esc_html( '$' . number_format( (float) $price, 0 ) ) : esc_html__( 'Enquire', 'bti-travel' );
                                ?>
                                <?php if ( $price ) : ?><small><?php esc_html_e( 'per person', 'bti-travel' ); ?></small><?php endif; ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn btn--outline"><?php esc_html_e( 'View Tour', 'bti-travel' ); ?></a>
                        </div>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>

            <?php bti_travel_pagination(); ?>

        <?php else : ?>
            <p class="text-center text-muted"><?php esc_html_e( 'No tours available yet. Check back soon!', 'bti-travel' ); ?></p>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
