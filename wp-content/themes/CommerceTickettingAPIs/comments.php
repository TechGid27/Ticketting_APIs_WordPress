<?php if (post_password_required()) return; ?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="text-xl font-bold text-gray-900 mb-6">
            <?php
            $comment_count = get_comments_number();
            printf(
                _nx('%d Comment', '%d Comments', $comment_count, 'comments title', 'commercetickettingapis'),
                number_format_i18n($comment_count)
            );
            ?>
        </h2>

        <ol class="list-none p-0 space-y-4">
            <?php wp_list_comments(array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 50,
            )); ?>
        </ol>

        <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
            <nav class="flex justify-between mt-8 pt-6 border-t border-gray-200 text-sm">
                <div class="text-primary font-medium"><?php previous_comments_link(__('&larr; Older Comments', 'commercetickettingapis')); ?></div>
                <div class="text-primary font-medium"><?php next_comments_link(__('Newer Comments &rarr;', 'commercetickettingapis')); ?></div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
        <p class="text-gray-500 text-center py-6"><?php _e('Comments are closed.', 'commercetickettingapis'); ?></p>
    <?php endif; ?>

    <?php
    comment_form(array(
        'title_reply_before' => '<h3 id="reply-title" class="text-lg font-bold text-gray-900 mb-4">',
        'title_reply_after'  => '</h3>',
        'class_submit'       => 'btn btn-primary',
        'comment_field'      => '<p class="comment-form-comment"><label for="comment" class="text-sm text-gray-600 block mb-2">' . _x('Comment', 'noun', 'commercetickettingapis') . '</label><textarea id="comment" name="comment" cols="45" rows="6" required class="w-full"></textarea></p>',
    ));
    ?>
</div>
