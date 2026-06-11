(function ($) {
    'use strict';

    $(document).ready(function () {
        initCategoryReorder();
        initAutoSlug();
        initFilterForm();
    });

    function initCategoryReorder() {
        var tree = $('.tm-tree');
        if (!tree.length) return;

        tree.sortable({
            handle: '.tm-tree-label',
            update: function () {
                var ids = [];
                tree.find('.tm-tree-item').each(function () {
                    ids.push($(this).data('id'));
                });

                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    data: {
                        action: 'tm_reorder_categories',
                        category_ids: ids,
                        _wpnonce: TM_ADMIN.nonce
                    },
                    success: function () {
                        // Reorder saved
                    }
                });
            }
        });
    }

    function initAutoSlug() {
        var nameField = $('#name');
        var slugField = $('#slug');

        if (nameField.length && slugField.length && !slugField.val()) {
            nameField.on('blur', function () {
                if (!slugField.val()) {
                    slugField.val(
                        nameField.val()
                            .toLowerCase()
                            .replace(/[^a-z0-9-]/g, '-')
                            .replace(/-+/g, '-')
                            .replace(/^-|-$/g, '')
                    );
                }
            });
        }
    }

    function initFilterForm() {
        var filters = $('.tm-filters select');
        if (filters.length) {
            filters.on('change', function () {
                $(this).closest('form').submit();
            });
        }
    }
})(jQuery);
