<div class="tm-ticket-form-wrap">
    <h2><?php esc_html_e('Submit a Ticket', 'ticket-management'); ?></h2>

    <div id="tm-kb-suggestions" class="tm-kb-suggestions" style="display:none;">
        <div class="tm-kb-suggestions-header">
            <span class="dashicons dashicons-lightbulb"></span>
            <?php esc_html_e('We found possible solutions in our Knowledgebase:', 'ticket-management'); ?>
        </div>
        <div id="tm-kb-suggestions-list" class="tm-kb-suggestions-list"></div>
        <p class="tm-kb-suggestions-dismiss">
            <a href="#" id="tm-dismiss-suggestions"><?php esc_html_e('These are not helpful, continue submitting', 'ticket-management'); ?></a>
        </p>
    </div>

    <div id="tm-kb-detail-modal" class="tm-modal" style="display:none;">
        <div class="tm-modal-backdrop"></div>
        <div class="tm-modal-content">
            <span class="tm-modal-close">&times;</span>
            <h3 id="tm-modal-title"></h3>
            <div id="tm-modal-body"></div>
            <p id="tm-modal-actions" style="margin-top:15px;text-align:center;">
                <button id="tm-modal-solved" class="tm-button tm-button-primary">
                    <?php esc_html_e('Yes, this solved my issue!', 'ticket-management'); ?>
                </button>
                <button id="tm-modal-unsolved" class="tm-button">
                    <?php esc_html_e('No, I still need help', 'ticket-management'); ?>
                </button>
            </p>
        </div>
    </div>

    <form method="post" class="tm-form" id="tm-ticket-form">
        <?php wp_nonce_field('tm_submit_ticket'); ?>
        <input type="hidden" name="tm_submit_ticket" value="1">

        <p>
            <label for="tm-title"><?php esc_html_e('Title *', 'ticket-management'); ?></label>
            <input type="text" name="title" id="tm-title" class="tm-input" required
                placeholder="<?php esc_attr_e('Brief description of your issue', 'ticket-management'); ?>"
                autocomplete="off">
            <span class="tm-hint"><?php esc_html_e('Type at least 3 characters and we\'ll check if a solution already exists.', 'ticket-management'); ?></span>
        </p>

        <p>
            <label for="tm-description"><?php esc_html_e('Description *', 'ticket-management'); ?></label>
            <textarea name="description" id="tm-description" class="tm-textarea" rows="6" required
                placeholder="<?php esc_attr_e('Describe your issue in detail', 'ticket-management'); ?>"></textarea>
        </p>

        <p>
            <label for="tm-category"><?php esc_html_e('Category', 'ticket-management'); ?></label>
            <select name="category_id" id="tm-category" class="tm-select">
                <option value=""><?php esc_html_e('Select Category', 'ticket-management'); ?></option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo esc_attr($cat->term_id); ?>">
                        <?php echo esc_html($cat->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="tm-department"><?php esc_html_e('Department', 'ticket-management'); ?></label>
            <select name="department_id" id="tm-department" class="tm-select">
                <option value=""><?php esc_html_e('Select Department', 'ticket-management'); ?></option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo esc_attr($dept->id); ?>">
                        <?php echo esc_html($dept->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="tm-priority"><?php esc_html_e('Priority', 'ticket-management'); ?></label>
            <select name="priority" id="tm-priority" class="tm-select">
                <?php foreach ($priorities as $key => $priority): ?>
                    <option value="<?php echo esc_attr($key); ?>">
                        <?php echo esc_html($priority['label']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <button type="submit" class="tm-button tm-button-primary" id="tm-submit-btn">
                <?php esc_html_e('Submit Ticket', 'ticket-management'); ?>
            </button>
        </p>
    </form>
</div>
