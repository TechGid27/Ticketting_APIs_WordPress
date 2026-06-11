<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tm_action'])) {
    if (!wp_verify_nonce($_POST['_wpnonce'], 'tm_category_action')) {
        echo '<div class="notice notice-error"><p>' . esc_html__('Security check failed.', 'ticket-management') . '</p></div>';
    } elseif (isset($_POST['tm_action'])) {
        $service = new \TicketManagement\Services\CategoryService();
        try {
            if ($_POST['tm_action'] === 'create') {
                $service->create([
                    'name' => $_POST['name'] ?? '',
                    'slug' => $_POST['slug'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'parent' => $_POST['parent'] ?? 0,
                    'department_id' => $_POST['department_id'] ?? null,
                    'color' => $_POST['color'] ?? '#6366f1',
                ]);
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Category created.', 'ticket-management') . '</p></div>';
            } elseif ($_POST['tm_action'] === 'delete' && !empty($_POST['id'])) {
                $service->delete((int) $_POST['id']);
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Category deleted.', 'ticket-management') . '</p></div>';
            }
        } catch (\Throwable $e) {
            echo '<div class="notice notice-error"><p>' . esc_html($e->getMessage()) . '</p></div>';
        }
    }
}
?>
<div class="wrap tm-wrap">
    <div class="tm-page-header">
        <h1><?php esc_html_e('Categories', 'ticket-management'); ?></h1>
    </div>

    <div class="tm-split-layout">
        <div class="tm-card">
            <div class="tm-card-header">
                <h2><?php esc_html_e('Add New Category', 'ticket-management'); ?></h2>
            </div>
            <div class="tm-card-body">
                <form method="post" class="tm-form">
                    <?php wp_nonce_field('tm_category_action'); ?>
                    <input type="hidden" name="tm_action" value="create">

                    <table class="form-table">
                        <tr>
                            <th><label for="cat-name"><?php esc_html_e('Name', 'ticket-management'); ?></label></th>
                            <td><input type="text" name="name" id="cat-name" class="regular-text" required></td>
                        </tr>
                        <tr>
                            <th><label for="cat-slug"><?php esc_html_e('Slug', 'ticket-management'); ?></label></th>
                            <td><input type="text" name="slug" id="cat-slug" class="regular-text"></td>
                        </tr>
                        <tr>
                            <th><label for="cat-parent"><?php esc_html_e('Parent', 'ticket-management'); ?></label></th>
                            <td>
                                <select name="parent" id="cat-parent">
                                    <option value="0"><?php esc_html_e('None (Top Level)', 'ticket-management'); ?></option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo esc_attr($cat->term_id); ?>"><?php echo esc_html($cat->name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="cat-dept"><?php esc_html_e('Department', 'ticket-management'); ?></label></th>
                            <td>
                                <select name="department_id" id="cat-dept">
                                    <option value=""><?php esc_html_e('None', 'ticket-management'); ?></option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?php echo esc_attr($dept->id); ?>"><?php echo esc_html($dept->name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="cat-color"><?php esc_html_e('Color', 'ticket-management'); ?></label></th>
                            <td><input type="color" name="color" id="cat-color" value="#6366f1"></td>
                        </tr>
                        <tr>
                            <th><label for="cat-desc"><?php esc_html_e('Description', 'ticket-management'); ?></label></th>
                            <td><textarea name="description" id="cat-desc" rows="3" class="large-text"></textarea></td>
                        </tr>
                    </table>

                    <p class="submit">
                        <button type="submit" class="button button-primary"><?php esc_html_e('Add Category', 'ticket-management'); ?></button>
                    </p>
                </form>
            </div>
        </div>

        <div class="tm-card">
            <div class="tm-card-header">
                <h2><?php esc_html_e('Category Tree', 'ticket-management'); ?></h2>
            </div>
            <div class="tm-card-body">
                <?php if (empty($categories)): ?>
                    <div class="tm-empty">
                        <span class="dashicons dashicons-category"></span>
                        <p><?php esc_html_e('No categories yet.', 'ticket-management'); ?></p>
                    </div>
                <?php else: ?>
                    <ul class="tm-tree">
                        <?php foreach ($categories as $cat): ?>
                            <li class="tm-tree-item" data-id="<?php echo esc_attr($cat->id); ?>">
                                <span class="tm-tree-label">
                                    <span class="tm-color-dot" style="background:<?php echo esc_attr($cat->color ?? '#6366f1'); ?>"></span>
                                    <?php echo esc_html($cat->name); ?>
                                    <small>(<?php echo esc_html($cat->ticket_count ?? 0); ?>)</small>
                                </span>
                                <span class="tm-tree-actions">
                                    <a href="#" class="tm-edit-cat" data-id="<?php echo esc_attr($cat->id); ?>"><?php esc_html_e('Edit', 'ticket-management'); ?></a>
                                    <form method="post" style="display:inline">
                                        <?php wp_nonce_field('tm_category_action'); ?>
                                        <input type="hidden" name="tm_action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo esc_attr($cat->id); ?>">
                                        <button type="submit" class="button-link-delete"
                                            onclick="return confirm('<?php esc_attr_e('Delete this category?', 'ticket-management'); ?>')">
                                            <?php esc_html_e('Delete', 'ticket-management'); ?>
                                        </button>
                                    </form>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
