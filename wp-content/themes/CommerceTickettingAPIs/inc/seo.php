<?php
/**
 * SEO Optimization Module
 * Adds schema markup, meta tags, Open Graph, Twitter Cards
 */

add_action('wp_head', 'commerce_ticketing_seo_head', 1);
function commerce_ticketing_seo_head()
{
    if (is_singular()) {
        global $post;
        $excerpt = has_excerpt($post->ID) ? get_the_excerpt() : wp_trim_words(get_the_content(), 30);
        $image   = get_the_post_thumbnail_url($post->ID, 'full');
        $title   = get_the_title();
        $url     = get_permalink();
        $site_name = get_bloginfo('name');
?>
        <meta property="og:title" content="<?php echo esc_attr($title); ?>"/>
        <meta property="og:description" content="<?php echo esc_attr($excerpt); ?>"/>
        <meta property="og:type" content="article"/>
        <meta property="og:url" content="<?php echo esc_url($url); ?>"/>
        <meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>"/>
        <meta property="og:locale" content="<?php echo esc_attr(get_locale()); ?>"/>
        <?php if ($image) : ?>
            <meta property="og:image" content="<?php echo esc_url($image); ?>"/>
            <meta property="og:image:width" content="1200"/>
            <meta property="og:image:height" content="630"/>
        <?php endif; ?>
        <meta name="twitter:card" content="summary_large_image"/>
        <meta name="twitter:title" content="<?php echo esc_attr($title); ?>"/>
        <meta name="twitter:description" content="<?php echo esc_attr($excerpt); ?>"/>
        <?php if ($image) : ?>
            <meta name="twitter:image" content="<?php echo esc_url($image); ?>"/>
        <?php endif; ?>
        <link rel="canonical" href="<?php echo esc_url($url); ?>"/>
<?php
    } elseif (is_home() || is_front_page()) {
        $site_name = get_bloginfo('name');
        $description = get_bloginfo('description');
?>
        <meta property="og:title" content="<?php echo esc_attr($site_name); ?>"/>
        <meta property="og:description" content="<?php echo esc_attr($description); ?>"/>
        <meta property="og:type" content="website"/>
        <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>"/>
        <meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>"/>
        <meta property="og:locale" content="<?php echo esc_attr(get_locale()); ?>"/>
        <meta name="twitter:card" content="summary"/>
        <meta name="twitter:title" content="<?php echo esc_attr($site_name); ?>"/>
        <meta name="twitter:description" content="<?php echo esc_attr($description); ?>"/>
        <link rel="canonical" href="<?php echo esc_url(home_url('/')); ?>"/>
<?php
    }
}

add_action('wp_head', 'commerce_ticketing_schema_markup');
function commerce_ticketing_schema_markup()
{
    if (is_singular()) {
        global $post;
        $schema = array(
            '@context'      => 'https://schema.org',
            '@type'         => 'Article',
            'headline'      => get_the_title(),
            'description'   => has_excerpt($post->ID) ? get_the_excerpt() : wp_trim_words(get_the_content(), 30),
            'datePublished' => get_the_date('c'),
            'dateModified'  => get_the_modified_date('c'),
            'author'        => array(
                '@type' => 'Person',
                'name'  => get_the_author(),
            ),
            'publisher'     => array(
                '@type' => 'Organization',
                'name'  => get_bloginfo('name'),
            ),
        );
        if (has_post_thumbnail()) {
            $schema['image'] = get_the_post_thumbnail_url(null, 'full');
        }
        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
    } elseif (is_home() || is_front_page()) {
        $schema = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'WebSite',
            'name'        => get_bloginfo('name'),
            'description' => get_bloginfo('description'),
            'url'         => home_url('/'),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
    }
}

add_filter('document_title_separator', 'commerce_ticketing_title_separator');
function commerce_ticketing_title_separator()
{
    return '|';
}

add_filter('the_seo_framework_title', 'commerce_ticketing_seo_framework_title');
function commerce_ticketing_seo_framework_title($title)
{
    if (is_home() || is_front_page()) {
        return get_bloginfo('name') . ' | ' . get_bloginfo('description');
    }
    return $title;
}
