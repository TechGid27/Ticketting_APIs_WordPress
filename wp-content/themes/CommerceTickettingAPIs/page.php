<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container mx-auto py-12 md:py-16">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('max-w-3xl mx-auto'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="rounded-lg overflow-hidden mb-10 shadow-md reveal">
                        <?php the_post_thumbnail('commerce-ticketing-wide', array('class' => 'w-full h-auto')); ?>
                    </div>
                <?php endif; ?>

                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight mb-6 reveal"><?php the_title(); ?></h1>

                <div class="entry-content prose max-w-none reveal" style="transition-delay:0.1s">
                    <?php the_content(); ?>
                </div>

                <?php wp_link_pages(array(
                    'before' => '<div class="flex justify-center gap-2 my-10 text-sm">' . __('Pages:', 'commercetickettingapis'),
                    'after'  => '</div>',
                )); ?>

                <?php if (comments_open() || get_comments_number()) : ?>
                    <div class="comments-section mt-16 pt-10 border-t border-gray-200 reveal">
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
