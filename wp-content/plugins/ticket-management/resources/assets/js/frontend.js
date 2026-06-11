(function ($) {
    'use strict';

    $(document).ready(function () {
        initDynamicCategoryFilter();
        initFormValidation();
        initLiveSearch();
        initKbSuggestBlocker();
        initKbSuggestionModal();
    });

    function initDynamicCategoryFilter() {
        var deptSelect = $('#tm-department');
        var catSelect = $('#tm-category');

        if (!deptSelect.length || !catSelect.length) return;

        deptSelect.on('change', function () {
            var deptId = $(this).val();

            catSelect.prop('disabled', true).html('<option>' + TM_FRONTEND.loading_text + '</option>');

            $.get(TM_FRONTEND.rest_url + 'categories/tree', {
                department_id: deptId
            }, function (data) {
                catSelect.empty().append('<option value="">' + TM_FRONTEND.select_category + '</option>');

                function addOptions(categories, level) {
                    $.each(categories, function (i, cat) {
                        var indent = '';
                        for (var j = 0; j < level; j++) indent += '- ';
                        catSelect.append(
                            $('<option>', {
                                value: cat.term_id,
                                text: indent + cat.name
                            })
                        );
                        if (cat.children) {
                            addOptions(cat.children, level + 1);
                        }
                    });
                }

                addOptions(data, 0);
                catSelect.prop('disabled', false);
            });
        });
    }

    function initFormValidation() {
        $('.tm-form').on('submit', function (e) {
            var valid = true;

            $(this).find('[required]').each(function () {
                if (!$(this).val()) {
                    $(this).addClass('tm-error-border');
                    valid = false;
                } else {
                    $(this).removeClass('tm-error-border');
                }
            });

            if (!valid) {
                e.preventDefault();
                alert(TM_FRONTEND.required_fields);
            }
        });
    }

    function initLiveSearch() {
        var searchInput = $('.tm-kb-search input[type="search"]');
        if (!searchInput.length) return;

        var timer;
        searchInput.on('keyup', function () {
            clearTimeout(timer);
            timer = setTimeout(function () {
                if (searchInput.val().length >= 2) {
                    searchInput.closest('form').submit();
                }
            }, 500);
        });
    }

    var kbSearchTimer = null;
    var kbDismissed = false;

    function initKbSuggestBlocker() {
        var titleInput = $('#tm-title');
        var suggestionsBox = $('#tm-kb-suggestions');
        var suggestionsList = $('#tm-kb-suggestions-list');

        if (!titleInput.length) return;

        titleInput.on('keyup', function () {
            var q = $(this).val();
            if (q.length < 3 || kbDismissed) {
                suggestionsBox.hide();
                return;
            }

            clearTimeout(kbSearchTimer);
            kbSearchTimer = setTimeout(function () {
                $.get(TM_FRONTEND.rest_url + 'knowledgebase/suggest', {
                    q: q
                }, function (res) {
                    if (!res.data || res.data.length === 0) {
                        suggestionsBox.hide();
                        return;
                    }

                    suggestionsList.empty();
                    $.each(res.data, function (i, article) {
                        var item = $('<div>').addClass('tm-kb-suggestion-item');
                        var link = $('<a>').attr('href', '#')
                            .addClass('tm-kb-suggestion-link')
                            .data('article', article)
                            .text(article.title);
                        var excerpt = $('<p>').addClass('tm-kb-suggestion-excerpt')
                            .text(article.excerpt);

                        item.append(link, excerpt);
                        suggestionsList.append(item);
                    });

                    var count = $('<p>').addClass('tm-kb-suggestion-count')
                        .text(res.total + ' article(s) found');
                    suggestionsList.append(count);

                    suggestionsBox.show();
                });
            }, 400);
        });

        $('#tm-dismiss-suggestions').on('click', function (e) {
            e.preventDefault();
            kbDismissed = true;
            suggestionsBox.hide();
        });
    }

    function initKbSuggestionModal() {
        var modal = $('#tm-kb-detail-modal');
        var backdrop = modal.find('.tm-modal-backdrop');
        var closeBtn = modal.find('.tm-modal-close');
        var titleEl = $('#tm-modal-title');
        var bodyEl = $('#tm-modal-body');
        var solvedBtn = $('#tm-modal-solved');
        var unsolvedBtn = $('#tm-modal-unsolved');

        $(document).on('click', '.tm-kb-suggestion-link', function (e) {
            e.preventDefault();
            var article = $(this).data('article');
            titleEl.text(article.title);
            bodyEl.html('<p>' + article.excerpt + '</p>');
            modal.show();
        });

        function closeModal() {
            modal.hide();
        }

        backdrop.on('click', closeModal);
        closeBtn.on('click', closeModal);

        solvedBtn.on('click', function () {
            $('#tm-kb-suggestions').hide();
            $('#tm-ticket-form').find('input, textarea, select, button').prop('disabled', true);
            modal.find('.tm-modal-content').html(
                '<div style="text-align:center;padding:30px;">' +
                '<span class="dashicons dashicons-yes" style="font-size:48px;color:#46b450;"></span>' +
                '<h3>' + TM_FRONTEND.solved_title + '</h3>' +
                '<p>' + TM_FRONTEND.solved_message + '</p>' +
                '</div>'
            );
        });

        unsolvedBtn.on('click', function () {
            kbDismissed = true;
            $('#tm-kb-suggestions').hide();
            closeModal();
        });
    }
})(jQuery);
