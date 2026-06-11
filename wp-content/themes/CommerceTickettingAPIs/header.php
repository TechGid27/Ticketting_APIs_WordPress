<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class('antialiased'); ?>>
<?php if (function_exists('wp_body_open')) wp_body_open(); ?>

<div id="page" class="site min-h-screen flex flex-col">
    <header id="masthead" class="site-header">
        <div class="container mx-auto">
            <div class="flex items-center justify-between h-16">
                <div class="site-branding flex items-center gap-3 min-w-0">
                    <?php if (has_custom_logo()) : ?>
                        <div class="custom-logo-link flex-shrink-0"><?php the_custom_logo(); ?></div>
                    <?php endif; ?>
                    <div class="min-w-0">
                        <?php if (is_front_page() && is_home()) : ?>
                            <h1 class="site-title m-0 truncate">
                                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
                            </h1>
                        <?php else : ?>
                            <p class="site-title m-0 truncate">
                                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
                            </p>
                        <?php endif; ?>
                        <?php $description = get_bloginfo('description', 'display'); if ($description || is_customize_preview()) : ?>
                            <p class="site-description m-0 truncate hidden sm:block"><?php echo $description; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e('Primary Menu', 'commercetickettingapis'); ?>">
                    <button id="menu-toggle" class="menu-toggle md:hidden" aria-controls="primary-menu" aria-expanded="false">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>
                    <div id="primary-menu" class="hidden md:block">
                        <?php wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu-list',
                            'menu_class'     => 'flex flex-col md:flex-row md:items-center md:gap-1 list-none m-0 p-0',
                            'container'      => false,
                            'fallback_cb'    => false,
                            'depth'          => 3,
                            'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        )); ?>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <div id="content" class="site-content flex-grow pt-16">
