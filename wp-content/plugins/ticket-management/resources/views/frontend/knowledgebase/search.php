<div class="tm-kb-search-results">
    <h2><?php esc_html_e('Search Results', 'ticket-management'); ?></h2>

    <form method="get" class="tm-kb-search">
        <input type="search" name="kb_search" class="tm-input"
            value="<?php echo esc_attr($_GET['kb_search'] ?? ''); ?>"
            placeholder="<?php esc_attr_e('Search articles...', 'ticket-management'); ?>">
        <button type="submit" class="tm-button"><?php esc_html_e('Search', 'ticket-management'); ?></button>
    </form>

    <?php if ($results && $results->have_posts()): ?>
        <p><?php printf(__('Found %d articles.', 'ticket-management'), $results->found_posts); ?></p>
        <?php while ($results->have_posts()): $results->the_post(); ?>
            <article class="tm-kb-article">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p><?php echo esc_html(get_the_excerpt()); ?></p>
            </article>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
    <?php else: ?>
        <p><?php esc_html_e('No articles found matching your search.', 'ticket-management'); ?></p>
    <?php endif; ?>
</div>
