<div class="tm-knowledgebase">
    <h2><?php esc_html_e('Knowledgebase', 'ticket-management'); ?></h2>

    <form method="get" class="tm-kb-search">
        <input type="search" name="kb_search" class="tm-input"
            placeholder="<?php esc_attr_e('Search articles...', 'ticket-management'); ?>"
            value="<?php echo esc_attr($_GET['kb_search'] ?? ''); ?>">
        <button type="submit" class="tm-button"><?php esc_html_e('Search', 'ticket-management'); ?></button>
    </form>

    <?php if (!empty($categories)): ?>
        <div class="tm-kb-categories">
            <h3><?php esc_html_e('Categories', 'ticket-management'); ?></h3>
            <div class="tm-kb-cat-grid">
                <?php foreach ($categories as $cat): ?>
                    <a href="?kb_category=<?php echo esc_attr($cat->term_id); ?>" class="tm-kb-cat-card">
                        <span class="tm-kb-cat-name"><?php echo esc_html($cat->name); ?></span>
                        <span class="tm-kb-cat-count"><?php echo esc_html($cat->count); ?> <?php esc_html_e('articles', 'ticket-management'); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($query->have_posts()): ?>
        <div class="tm-kb-articles">
            <h3><?php esc_html_e('Articles', 'ticket-management'); ?></h3>
            <?php while ($query->have_posts()): $query->the_post(); ?>
                <article class="tm-kb-article">
                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                    <p><?php echo esc_html(get_the_excerpt()); ?></p>
                </article>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    <?php elseif (empty($_GET['kb_search']) && !isset($_GET['kb_category'])): ?>
        <p><?php esc_html_e('No articles published yet.', 'ticket-management'); ?></p>
    <?php endif; ?>

    <?php if (!empty($popular)): ?>
        <div class="tm-kb-popular">
            <h3><?php esc_html_e('Popular Articles', 'ticket-management'); ?></h3>
            <ul>
                <?php foreach ($popular as $article): ?>
                    <li><a href="<?php echo esc_url(get_permalink($article->ID)); ?>"><?php echo esc_html($article->post_title); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>
