<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container mx-auto py-12 md:py-16">
        <header class="mb-12 reveal">
            <span class="text-sm font-semibold text-primary uppercase tracking-wider"><?php _e('Latest', 'commercetickettingapis'); ?></span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 mt-2 tracking-tight"><?php _e('All Posts', 'commercetickettingapis'); ?></h1>
        </header>

        <?php if (have_posts()) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/content', get_post_type()); ?>
                <?php endwhile; ?>
            </div>

            <div class="mt-12 reveal">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => '&larr; ' . __('Previous', 'commercetickettingapis'),
                    'next_text' => __('Next', 'commercetickettingapis') . ' &rarr;',
                ));
                ?>
            </div>
        <?php else : ?>
            <div class="text-center py-20 reveal">
                <p class="text-gray-500"><?php _e('No posts found.', 'commercetickettingapis'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
