<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container mx-auto py-12 md:py-16">
        <header class="mb-12 reveal">
            <span class="text-sm font-semibold text-primary uppercase tracking-wider"><?php _e('Archive', 'commercetickettingapis'); ?></span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 mt-2 tracking-tight">
                <?php
                if (is_category()) single_cat_title();
                elseif (is_tag()) single_tag_title();
                elseif (is_author()) printf(__('Author: %s', 'commercetickettingapis'), '<span>' . get_the_author() . '</span>');
                elseif (is_day()) printf(__('Day: %s', 'commercetickettingapis'), '<span>' . get_the_date() . '</span>');
                elseif (is_month()) printf(__('Month: %s', 'commercetickettingapis'), '<span>' . get_the_date(_x('F Y', 'monthly archives date format', 'commercetickettingapis')) . '</span>');
                elseif (is_year()) printf(__('Year: %s', 'commercetickettingapis'), '<span>' . get_the_date(_x('Y', 'yearly archives date format', 'commercetickettingapis')) . '</span>');
                elseif (is_post_type_archive()) post_type_archive_title();
                else _e('Archives', 'commercetickettingapis');
                ?>
            </h1>
            <?php $term_description = term_description(); if (!empty($term_description)) : ?>
                <p class="text-gray-500 mt-4 max-w-xl"><?php echo $term_description; ?></p>
            <?php endif; ?>
        </header>

        <?php if (have_posts()) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                <?php $delay = 0; while (have_posts()) : the_post(); ?>
                    <article class="post-card reveal" style="transition-delay:<?php echo $delay; ?>s">
                        <div class="post-card-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('commerce-ticketing-card', array('class' => 'w-full h-56 object-cover object-center')); ?>
                            <?php else : ?>
                                <div class="w-full h-56 bg-gray-100"></div>
                            <?php endif; ?>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                                <span><?php echo get_the_date('M j, Y'); ?></span>
                                <?php if (has_category()) : ?>
                                    <span>&middot;</span>
                                    <span><?php the_category(', '); ?></span>
                                <?php endif; ?>
                            </div>
                            <h2 class="text-lg font-bold text-gray-900 mb-2 leading-snug">
                                <a href="<?php the_permalink(); ?>" class="text-gray-900 hover:text-primary transition-colors no-underline">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <p class="text-sm text-gray-500 leading-relaxed"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>
                            <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:text-primary-dark transition-colors mt-3 no-underline">
                                <?php _e('Read More', 'commercetickettingapis'); ?>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </article>
                <?php $delay += 0.1; endwhile; ?>
            </div>

            <div class="mt-12 reveal">
                <?php the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => '&larr; ' . __('Previous', 'commercetickettingapis'),
                    'next_text' => __('Next', 'commercetickettingapis') . ' &rarr;',
                )); ?>
            </div>
        <?php else : ?>
            <div class="text-center py-20 reveal">
                <p class="text-gray-500 mb-8"><?php _e('No posts found.', 'commercetickettingapis'); ?></p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary"><?php _e('Back to Home', 'commercetickettingapis'); ?></a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
