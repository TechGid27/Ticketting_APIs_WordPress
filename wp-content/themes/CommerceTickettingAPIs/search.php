<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container mx-auto py-12 md:py-16">
        <header class="mb-12 reveal">
            <span class="text-sm font-semibold text-primary uppercase tracking-wider"><?php _e('Search', 'commercetickettingapis'); ?></span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-2 tracking-tight">
                <?php printf(__('Results for: %s', 'commercetickettingapis'), '<span class="text-primary">' . get_search_query() . '</span>'); ?>
            </h1>
        </header>

        <?php if (have_posts()) : ?>
            <div class="space-y-6">
                <?php $delay = 0; while (have_posts()) : the_post(); ?>
                    <article class="card reveal" style="transition-delay:<?php echo $delay; ?>s">
                        <div class="card-body flex flex-col sm:flex-row gap-6">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="sm:w-48 flex-shrink-0">
                                    <?php the_post_thumbnail('medium', array('class' => 'w-full h-32 sm:h-28 object-cover rounded')); ?>
                                </div>
                            <?php endif; ?>
                            <div class="flex-grow">
                                <h2 class="text-xl font-bold text-gray-900 mb-2">
                                    <a href="<?php the_permalink(); ?>" class="text-gray-900 hover:text-primary transition-colors no-underline">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                                <p class="text-sm text-gray-400 mb-3"><?php echo get_the_date(); ?></p>
                                <p class="text-sm text-gray-600 leading-relaxed"><?php echo wp_trim_words(get_the_excerpt(), 25); ?></p>
                                <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:text-primary-dark transition-colors mt-3 no-underline">
                                    <?php _e('Read More', 'commercetickettingapis'); ?> &rarr;
                                </a>
                            </div>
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
            <div class="max-w-md mx-auto text-center py-20 reveal">
                <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                </div>
                <p class="text-lg text-gray-600 mb-6"><?php _e('No results match your search.', 'commercetickettingapis'); ?></p>
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
