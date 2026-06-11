<aside id="secondary" class="widget-area">
    <?php if (is_active_sidebar('sidebar-1')) : ?>
        <?php dynamic_sidebar('sidebar-1'); ?>
    <?php else : ?>
        <div class="card p-6 mb-6 reveal">
            <h3 class="widget-title"><?php _e('Search', 'commercetickettingapis'); ?></h3>
            <?php get_search_form(); ?>
        </div>

        <div class="card p-6 mb-6 reveal" style="transition-delay:0.05s">
            <h3 class="widget-title"><?php _e('Recent Posts', 'commercetickettingapis'); ?></h3>
            <ul>
                <?php
                $recent_posts = wp_get_recent_posts(array('numberposts' => 5, 'post_status' => 'publish'));
                foreach ($recent_posts as $post) : ?>
                    <li><a href="<?php echo get_permalink($post['ID']); ?>"><?php echo $post['post_title']; ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="card p-6 mb-6 reveal" style="transition-delay:0.1s">
            <h3 class="widget-title"><?php _e('Categories', 'commercetickettingapis'); ?></h3>
            <ul>
                <?php wp_list_categories(array('title_li' => '', 'show_count' => true)); ?>
            </ul>
        </div>
    <?php endif; ?>
</aside>
