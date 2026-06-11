<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container mx-auto py-12 md:py-16">
        <div class="lg:flex lg:gap-12">
            <div class="lg:w-2/3">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="rounded-lg overflow-hidden mb-8 shadow-md reveal">
                                <?php the_post_thumbnail('commerce-ticketing-wide', array('class' => 'w-full h-auto')); ?>
                            </div>
                        <?php endif; ?>

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight mb-4 reveal"><?php the_title(); ?></h1>

                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-8 reveal" style="transition-delay:0.05s">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                <?php echo get_the_date('M j, Y'); ?>
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                <?php the_author(); ?>
                            </span>
                            <?php if (has_category()) : ?>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/></svg>
                                    <?php the_category(', '); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="entry-content prose max-w-none reveal" style="transition-delay:0.1s">
                            <?php the_content(); ?>
                        </div>

                        <?php wp_link_pages(array(
                            'before' => '<div class="flex justify-center gap-2 my-10 text-sm">' . __('Pages:', 'commercetickettingapis'),
                            'after'  => '</div>',
                        )); ?>

                        <?php if (has_tag()) : ?>
                            <div class="flex flex-wrap gap-2 mt-10 reveal">
                                <?php the_tags('', '', ''); ?>
                            </div>
                        <?php endif; ?>

                        <nav class="flex justify-between mt-16 pt-8 border-t border-gray-200 reveal">
                            <div class="max-w-[45%]">
                                <?php previous_post_link('%link', '<span class="text-xs text-gray-400 uppercase tracking-wider">' . __('Previous', 'commercetickettingapis') . '</span><span class="block text-sm text-primary hover:text-primary-dark transition-colors mt-1">%title</span>'); ?>
                            </div>
                            <div class="max-w-[45%] text-right">
                                <?php next_post_link('%link', '<span class="text-xs text-gray-400 uppercase tracking-wider">' . __('Next', 'commercetickettingapis') . '</span><span class="block text-sm text-primary hover:text-primary-dark transition-colors mt-1">%title</span>'); ?>
                            </div>
                        </nav>

                        <?php if (comments_open() || get_comments_number()) : ?>
                            <div class="comments-section mt-16 pt-10 border-t border-gray-200 reveal">
                                <?php comments_template(); ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endwhile; ?>
            </div>

            <aside class="lg:w-1/3 mt-12 lg:mt-0">
                <?php get_sidebar(); ?>
            </aside>
        </div>
    </div>
</main>

<?php get_footer(); ?>
