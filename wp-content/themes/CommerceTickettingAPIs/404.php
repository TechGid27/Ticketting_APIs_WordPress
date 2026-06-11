<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container mx-auto py-20 md:py-28 text-center">
        <div class="max-w-lg mx-auto reveal">
            <div class="text-7xl sm:text-8xl md:text-9xl font-extrabold text-gray-200 leading-none mb-4">404</div>
            <div class="w-16 h-1 bg-primary mx-auto rounded-full mb-8"></div>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4"><?php _e('Page Not Found', 'commercetickettingapis'); ?></h2>
            <p class="text-gray-500 mb-10 leading-relaxed"><?php _e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'commercetickettingapis'); ?></p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary btn-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                <?php _e('Back to Home', 'commercetickettingapis'); ?>
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>
