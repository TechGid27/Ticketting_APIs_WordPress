<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tm_action'])) {
    if (!wp_verify_nonce($_POST['_wpnonce'], 'tm_kb_action')) {
        echo '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
    } elseif ($_POST['tm_action'] === 'create') {
        $service = new \TicketManagement\Services\KnowledgebaseService();
        try {
            $article = $service->create([
                'title' => $_POST['title'] ?? '',
                'content' => $_POST['content'] ?? '',
                'excerpt' => $_POST['excerpt'] ?? '',
                'status' => $_POST['status'] ?? 'draft',
            ], get_current_user_id());
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Article created.', 'ticket-management') . '</p></div>';
        } catch (\Throwable $e) {
            echo '<div class="notice notice-error"><p>' . esc_html($e->getMessage()) . '</p></div>';
        }
    } elseif ($_POST['tm_action'] === 'delete' && !empty($_POST['id'])) {
        $service = new \TicketManagement\Services\KnowledgebaseService();
        $service->delete((int) $_POST['id']);
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Article deleted.', 'ticket-management') . '</p></div>';
    }
}
?>
<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('Knowledgebase', 'ticket-management'); ?></h1>
        <div class="tm-page-actions">
            <a href="#" class="page-title-action" id="tm-show-add-article"><?php esc_html_e('Add New Article', 'ticket-management'); ?></a>
        </div>
    </div>

    <div id="tm-add-article-card" class="tm-card" style="display:none;">
        <div class="tm-card-header">
            <h2><?php esc_html_e('New Article', 'ticket-management'); ?></h2>
        </div>
        <div class="tm-card-body">
            <form method="post" class="tm-form">
                <?php wp_nonce_field('tm_kb_action'); ?>
                <input type="hidden" name="tm_action" value="create">

                <table class="form-table">
                    <tr>
                        <th><label for="kb-title"><?php esc_html_e('Title', 'ticket-management'); ?></label></th>
                        <td><input type="text" name="title" id="kb-title" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="kb-excerpt"><?php esc_html_e('Excerpt', 'ticket-management'); ?></label></th>
                        <td><textarea name="excerpt" id="kb-excerpt" rows="2" class="large-text"></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="kb-content"><?php esc_html_e('Content', 'ticket-management'); ?></label></th>
                        <td><?php wp_editor('', 'kb-content', ['textarea_rows' => 10, 'media_buttons' => false]); ?></td>
                    </tr>
                    <tr>
                        <th><label for="kb-status"><?php esc_html_e('Status', 'ticket-management'); ?></label></th>
                        <td>
                            <select name="status" id="kb-status">
                                <option value="draft"><?php esc_html_e('Draft', 'ticket-management'); ?></option>
                                <option value="publish"><?php esc_html_e('Published', 'ticket-management'); ?></option>
                            </select>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary"><?php esc_html_e('Create Article', 'ticket-management'); ?></button>
                    <button type="button" class="button" id="tm-hide-add-article"><?php esc_html_e('Cancel', 'ticket-management'); ?></button>
                </p>
            </form>
        </div>
    </div>

    <div class="tm-card">
        <div class="tm-card-header">
            <h2><?php esc_html_e('Articles', 'ticket-management'); ?></h2>
        </div>
        <div class="tm-card-body">
            <?php if (empty($articles)): ?>
                <div class="tm-empty">
                    <span class="dashicons dashicons-book"></span>
                    <p><?php esc_html_e('No articles yet.', 'ticket-management'); ?></p>
                </div>
            <?php else: ?>
                <div class="tm-table-wrap" style="box-shadow:none;border:none;margin:0;">
                    <table class="tm-table tm-kb-table">
                        <thead>
                            <tr>
                                <th><?php esc_html_e('Title', 'ticket-management'); ?></th>
                                <th><?php esc_html_e('Status', 'ticket-management'); ?></th>
                                <th><?php esc_html_e('Categories', 'ticket-management'); ?></th>
                                <th><?php esc_html_e('Date', 'ticket-management'); ?></th>
                                <th><?php esc_html_e('Actions', 'ticket-management'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $article): ?>
                                <tr>
                                    <td><?php echo esc_html($article->post_title); ?></td>
                                    <td>
                                        <span class="tm-status tm-status-<?php echo esc_attr($article->post_status); ?>">
                                            <?php echo esc_html($article->post_status); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php $terms = wp_get_object_terms($article->ID, 'tm_kb_category');
                                        if (!empty($terms)): ?>
                                            <?php foreach ($terms as $term): ?>
                                                <span class="tm-agent-badge"><?php echo esc_html($term->name); ?></span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <em style="color:var(--tm-gray-400)"><?php esc_html_e('None', 'ticket-management'); ?></em>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($article->post_date))); ?></td>
                                    <td>
                                        <form method="post" style="display:inline">
                                            <?php wp_nonce_field('tm_kb_action'); ?>
                                            <input type="hidden" name="tm_action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo esc_attr($article->ID); ?>">
                                            <button type="submit" class="button-link-delete"
                                                onclick="return confirm('<?php esc_attr_e('Delete this article?', 'ticket-management'); ?>')">
                                                <?php esc_html_e('Delete', 'ticket-management'); ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    $('#tm-show-add-article').on('click', function(e) {
        e.preventDefault();
        $('#tm-add-article-card').slideDown(200);
    });
    $('#tm-hide-add-article').on('click', function() {
        $('#tm-add-article-card').slideUp(200);
    });
});
</script>
