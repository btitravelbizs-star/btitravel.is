<?php
/**
 * Template Name: Contact Page
 */
get_header();
bti_travel_breadcrumbs();
?>

<main id="primary" class="section">
    <div class="container">

        <div class="section__header">
            <h1><?php the_title(); ?></h1>
            <p><?php esc_html_e( 'Have a question or ready to start planning? We\'d love to hear from you.', 'bti-travel' ); ?></p>
        </div>

        <div class="contact-grid">

            <!-- Contact Form -->
            <div>
                <h2><?php esc_html_e( 'Send a Message', 'bti-travel' ); ?></h2>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:1.5rem;">
                    <?php wp_nonce_field( 'bti_contact', 'bti_contact_nonce' ); ?>
                    <input type="hidden" name="action" value="bti_contact">

                    <div class="form-group">
                        <label for="contact-name"><?php esc_html_e( 'Full Name *', 'bti-travel' ); ?></label>
                        <input type="text" id="contact-name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="contact-email"><?php esc_html_e( 'Email Address *', 'bti-travel' ); ?></label>
                        <input type="email" id="contact-email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="contact-phone"><?php esc_html_e( 'Phone Number', 'bti-travel' ); ?></label>
                        <input type="tel" id="contact-phone" name="phone">
                    </div>
                    <div class="form-group">
                        <label for="contact-destination"><?php esc_html_e( 'Interested Destination', 'bti-travel' ); ?></label>
                        <input type="text" id="contact-destination" name="destination" placeholder="<?php esc_attr_e( 'e.g. Bali, Patagonia, Japan…', 'bti-travel' ); ?>">
                    </div>
                    <div class="form-group">
                        <label for="contact-message"><?php esc_html_e( 'Message *', 'bti-travel' ); ?></label>
                        <textarea id="contact-message" name="message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary"><?php esc_html_e( 'Send Message', 'bti-travel' ); ?></button>
                </form>
            </div>

            <!-- Contact Info -->
            <div>
                <h2><?php esc_html_e( 'Get in Touch', 'bti-travel' ); ?></h2>
                <p style="color:var(--color-muted);margin-bottom:2rem;"><?php esc_html_e( 'Our travel specialists are available Monday–Friday 9am–6pm (local time).', 'bti-travel' ); ?></p>

                <div class="contact-info__item">
                    <div class="contact-info__icon">&#128205;</div>
                    <div>
                        <strong><?php esc_html_e( 'Office Address', 'bti-travel' ); ?></strong>
                        <p style="margin:0;color:var(--color-muted);">123 Travel Street<br>City, Country 00000</p>
                    </div>
                </div>

                <div class="contact-info__item">
                    <div class="contact-info__icon">&#128222;</div>
                    <div>
                        <strong><?php esc_html_e( 'Phone', 'bti-travel' ); ?></strong>
                        <p style="margin:0;"><a href="tel:+10000000000">+1 (000) 000-0000</a></p>
                    </div>
                </div>

                <div class="contact-info__item">
                    <div class="contact-info__icon">&#128140;</div>
                    <div>
                        <strong><?php esc_html_e( 'Email', 'bti-travel' ); ?></strong>
                        <p style="margin:0;"><a href="mailto:info@btitravel.com">info@btitravel.com</a></p>
                    </div>
                </div>

                <!-- Google Map Placeholder -->
                <div style="margin-top:2rem;background:var(--color-light);border-radius:var(--radius-lg);height:260px;display:flex;align-items:center;justify-content:center;color:var(--color-muted);">
                    <?php esc_html_e( 'Map — embed your Google Maps iframe here', 'bti-travel' ); ?>
                </div>
            </div>

        </div><!-- .contact-grid -->

        <!-- Page Content -->
        <?php while ( have_posts() ) : the_post(); ?>
            <?php if ( get_the_content() ) : ?>
            <div class="entry-content" style="margin-top:4rem;">
                <?php the_content(); ?>
            </div>
            <?php endif; ?>
        <?php endwhile; ?>

    </div>
</main>

<?php get_footer(); ?>
