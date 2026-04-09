<?php
/**
 * Section: Good To Know
 * Used on all Main Pages.
 *
 * ACF Fields (registered in inc/acf-fields.php):
 *   gtk_heading  — Text      (default: "GOOD TO KNOW")
 *   gtk_items    — Repeater
 *     ├── gtk_icon   — Image (returns array)
 *     ├── gtk_title  — Text
 *     └── gtk_body   — Textarea
 */

$heading = get_field( 'gtk_heading' ) ?: __( 'GOOD TO KNOW', 'bti-travel' );
$items   = get_field( 'gtk_items' );

if ( ! $items ) return;
?>
<section class="good-to-know js-reveal">
    <div class="good-to-know__inner">
        <h2 class="good-to-know__heading"><?php echo esc_html( $heading ); ?></h2>
        <div class="good-to-know__grid">
            <?php foreach ( $items as $item ) :
                $icon = $item['gtk_icon'] ?? null;
            ?>
            <div class="good-to-know__item">
                <?php if ( $icon ) : ?>
                    <div class="good-to-know__icon">
                        <img src="<?php echo esc_url( $icon['url'] ); ?>"
                             alt="<?php echo esc_attr( $icon['alt'] ?? '' ); ?>"
                             width="48" height="48" loading="lazy">
                    </div>
                <?php endif; ?>
                <h3 class="good-to-know__title"><?php echo esc_html( $item['gtk_title'] ?? '' ); ?></h3>
                <p class="good-to-know__body"><?php echo esc_html( $item['gtk_body'] ?? '' ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
