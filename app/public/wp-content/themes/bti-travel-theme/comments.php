<?php
/**
 * Comments Template
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area" style="margin-top:3rem;padding-top:2rem;border-top:1px solid var(--color-border);">

    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            <?php
            $count = get_comments_number();
            printf(
                /* translators: %d: number of comments */
                esc_html( _n( '%d Comment', '%d Comments', $count, 'bti-travel' ) ),
                esc_html( number_format_i18n( $count ) )
            );
            ?>
        </h2>

        <ol class="comment-list" style="list-style:none;padding:0;margin:1.5rem 0 2rem;">
            <?php
            wp_list_comments( [
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 48,
            ] );
            ?>
        </ol>

        <?php the_comments_pagination(); ?>
    <?php endif; ?>

    <?php
    if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
    ?>
        <p class="no-comments text-muted"><?php esc_html_e( 'Comments are closed.', 'bti-travel' ); ?></p>
    <?php endif; ?>

    <?php
    comment_form( [
        'title_reply'        => __( 'Leave a Reply', 'bti-travel' ),
        'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
        'title_reply_after'  => '</h2>',
        'class_form'         => 'comment-form',
        'class_submit'       => 'btn btn--primary',
    ] );
    ?>

</div><!-- #comments -->
