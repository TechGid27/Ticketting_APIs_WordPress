<article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
    <div class="post-card-image">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('commerce-ticketing-card', array('class' => 'w-full h-56 object-cover object-center')); ?>
        <?php else : ?>
            <div class="w-full h-56 bg-gray-100"></div>
        <?php endif; ?>
    </div>
    <div class="p-5">
        <?php if ('post' === get_post_type()) : ?>
            <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                <span><?php echo get_the_date('M j, Y'); ?></span>
                <span>&middot;</span>
                <span><?php the_category(', '); ?></span>
            </div>
        <?php endif; ?>
        <h2 class="text-lg font-bold text-gray-900 mb-2 leading-snug">
            <a href="<?php the_permalink(); ?>" class="text-gray-900 hover:text-primary transition-colors no-underline">
                <?php the_title(); ?>
            </a>
        </h2>
        <p class="text-sm text-gray-500 leading-relaxed">
            <?php echo wp_trim_words(get_the_excerpt(), 18); ?>
        </p>
        <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:text-primary-dark transition-colors mt-3 no-underline">
            <?php _e('Read More', 'commercetickettingapis'); ?>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</article>
