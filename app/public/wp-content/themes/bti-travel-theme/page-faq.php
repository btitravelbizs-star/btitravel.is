<?php
/**
 * Template Name: FAQ
 * Template Post Type: page
 */
get_header();
get_template_part( 'template-parts/sections/hero-static' );

$faq_intro_heading = get_field( 'faq_intro_heading' ) ?: 'Everything you need to know';
$faq_intro_body    = get_field( 'faq_intro_body' )    ?: 'Find answers to common questions about our tours, booking process, and what to expect on your Icelandic adventure.';

// FAQ items come from the bti_faq custom post type. Edit them in WP Admin → FAQs.
$faq_query = new WP_Query( [
    'post_type'      => 'bti_faq',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => [ 'menu_order' => 'ASC', 'date' => 'ASC' ],
] );

$faq_outro_heading = get_field( 'faq_outro_heading' ) ?: 'Got More Questions?';
$faq_outro_body    = get_field( 'faq_outro_body' )    ?: "Our team of Iceland experts is just a message away. Whether you're curious about tour details, weather prep, or which adventure suits you best, we're here to help. Contact our support team and let's plan your perfect Iceland experience.";
$faq_email         = get_field( 'faq_contact_email' ) ?: 'info@btitravel.is';

// Auto-link the literal "Contact our support team" phrase to a mailto.
$mail_link = '<a class="faq-outro__link" href="' . esc_attr( 'mailto:' . $faq_email ) . '">' . esc_html__( 'Contact our support team', 'bti-travel' ) . '</a>';
$faq_outro_body_html = preg_replace(
    '/Contact our support team/i',
    $mail_link,
    esc_html( $faq_outro_body ),
    1
);
?>

<!-- ── Intro: heading + description ───────────────────────────── -->
<section class="faq-intro p-xl-5">
    <div class="container-fluid p-4 p-xl-0 p-xxl-5">
        <div class="faq-intro__grid">
            <h2 class="faq-intro__heading"><?php echo esc_html( $faq_intro_heading ); ?></h2>
            <p class="faq-intro__body"><?php echo esc_html( $faq_intro_body ); ?></p>
        </div>
    </div>
</section>

<!-- ── FAQ List (accordion) ───────────────────────────────────── -->
<section class="faq-list px-xl-5">
    <div class="container-fluid px-xl-0 px-xxl-5">
        <?php if ( $faq_query->have_posts() ) : ?>
        <ul class="faq-list__items" role="list">
            <?php while ( $faq_query->have_posts() ) : $faq_query->the_post(); ?>
                <li class="faq-item p-4 p-xl-5">
                    <div class="faq-item__head">
                        <span class="faq-item__icon" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/icon-faq-question.svg' ); ?>" alt="" width="28" height="28" loading="lazy" decoding="async"></span>
                        <h3 class="faq-item__q"><?php the_title(); ?></h3>
                    </div>
                    <div class="faq-item__a"><?php the_content(); ?></div>
                </li>
            <?php endwhile; wp_reset_postdata(); ?>
        </ul>
        <?php endif; ?>
    </div>
</section>

<!-- ── Outro: contact CTA ─────────────────────────────────────── -->
<section class="faq-outro p-xl-5">
    <div class="container-fluid p-4 p-xxl-5">
        <h3 class="faq-outro__heading"><?php echo esc_html( $faq_outro_heading ); ?></h3>
        <p class="faq-outro__body"><?php echo $faq_outro_body_html; ?></p>
    </div>
</section>

<?php get_footer(); ?>
