/**
 * Visual Builder JavaScript
 *
 * @package EasySite_Builder
 */

(function($) {
    'use strict';

    var ESBBuilder = {
        init: function() {
            this.bindEvents();
            this.initSortable();
            this.makeContentEditable();
        },

        bindEvents: function() {
            // Add Block
            $(document).on('click', '#esb-add-block', this.showBlockSelector);
            $(document).on('click', '.esb-block-type', this.addBlock);

            // Apply Preset
            $(document).on('click', '#esb-apply-preset', this.showPresetSelector);
            $(document).on('click', '.esb-apply-preset-option', this.applyPreset);

            // Block Controls
            $(document).on('click', '.esb-delete-block', this.deleteBlock);
            $(document).on('click', '.esb-duplicate-block', this.duplicateBlock);
            $(document).on('click', '.esb-edit-block', this.editBlock);

            // Save Changes
            $(document).on('click', '#esb-save-changes', this.saveChanges);

            // Modal Close
            $(document).on('click', '.esb-modal-close', this.closeModal);
            $(document).on('click', '.esb-modal', function(e) {
                if ($(e.target).hasClass('esb-modal')) {
                    ESBBuilder.closeModal();
                }
            });

            // Track changes
            $(document).on('input', '[contenteditable="true"]', this.markAsChanged);
        },

        initSortable: function() {
            if (typeof Sortable !== 'undefined') {
                var container = document.getElementById('esb-blocks-container');
                if (container) {
                    Sortable.create(container, {
                        animation: 150,
                        handle: '.esb-move-block',
                        ghostClass: 'esb-ghost',
                        onEnd: function() {
                            ESBBuilder.markAsChanged();
                        }
                    });
                }
            }
        },

        makeContentEditable: function() {
            $('.esb-builder-canvas [contenteditable="true"]').on('blur', function() {
                ESBBuilder.updateBlockContent($(this));
            });
        },

        showBlockSelector: function(e) {
            e.preventDefault();
            $('#esb-block-selector-modal').fadeIn(200);
        },

        showPresetSelector: function(e) {
            e.preventDefault();
            if (confirm(esbBuilder.strings.confirmPreset || 'This will replace all current blocks. Continue?')) {
                $('#esb-preset-selector-modal').fadeIn(200);
            }
        },

        closeModal: function() {
            $('.esb-modal').fadeOut(200);
        },

        addBlock: function(e) {
            e.preventDefault();
            var blockType = $(this).data('block-type');

            $.ajax({
                url: esbBuilder.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'esb_add_block',
                    nonce: esbBuilder.nonce,
                    post_id: esbBuilder.postId,
                    block_type: blockType
                },
                beforeSend: function() {
                    ESBBuilder.showLoader();
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    }
                },
                complete: function() {
                    ESBBuilder.hideLoader();
                    ESBBuilder.closeModal();
                }
            });
        },

        applyPreset: function(e) {
            e.preventDefault();
            var preset = $(this).closest('.esb-preset-option').data('preset');

            $.ajax({
                url: esbBuilder.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'esb_apply_preset',
                    nonce: esbBuilder.nonce,
                    post_id: esbBuilder.postId,
                    preset: preset
                },
                beforeSend: function() {
                    ESBBuilder.showLoader();
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    }
                },
                complete: function() {
                    ESBBuilder.hideLoader();
                    ESBBuilder.closeModal();
                }
            });
        },

        deleteBlock: function(e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete this block?')) {
                return;
            }

            var $wrapper = $(this).closest('.esb-block-wrapper');
            var blockId = $wrapper.data('block-id');

            $.ajax({
                url: esbBuilder.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'esb_delete_block',
                    nonce: esbBuilder.nonce,
                    post_id: esbBuilder.postId,
                    block_id: blockId
                },
                beforeSend: function() {
                    $wrapper.fadeOut(300);
                },
                success: function(response) {
                    if (response.success) {
                        $wrapper.remove();
                        ESBBuilder.showNotice('Block deleted', 'success');
                    }
                }
            });
        },

        duplicateBlock: function(e) {
            e.preventDefault();
            var $wrapper = $(this).closest('.esb-block-wrapper');
            var blockId = $wrapper.data('block-id');

            $.ajax({
                url: esbBuilder.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'esb_duplicate_block',
                    nonce: esbBuilder.nonce,
                    post_id: esbBuilder.postId,
                    block_id: blockId
                },
                beforeSend: function() {
                    ESBBuilder.showLoader();
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    }
                },
                complete: function() {
                    ESBBuilder.hideLoader();
                }
            });
        },

        editBlock: function(e) {
            e.preventDefault();
            var $wrapper = $(this).closest('.esb-block-wrapper');
            var $block = $wrapper.find('.esb-block');

            // Toggle highlighting
            $block.toggleClass('esb-editing');

            // Focus on first editable element
            var $editable = $block.find('[contenteditable="true"]').first();
            if ($editable.length) {
                $editable.focus();
            }
        },

        updateBlockContent: function($element) {
            // Store updated content
            var $wrapper = $element.closest('.esb-block-wrapper');
            $wrapper.addClass('esb-modified');
            ESBBuilder.markAsChanged();
        },

        saveChanges: function(e) {
            e.preventDefault();

            // Collect all blocks data
            var blocks = [];
            $('#esb-blocks-container .esb-block-wrapper').each(function() {
                var blockId = $(this).data('block-id');
                var $block = $(this).find('.esb-block');
                var blockType = $block.data('block-type');

                // Collect editable content
                var blockData = {
                    id: blockId,
                    type: blockType,
                    settings: {}
                };

                // Gather content from contenteditable elements
                $(this).find('[contenteditable="true"]').each(function() {
                    var $this = $(this);
                    var className = $this.attr('class');
                    var content = $this.html();

                    // Store content based on element class
                    if (className && className.includes('esb-')) {
                        var key = className.match(/esb-[\w-]+/)[0].replace('esb-', '').replace(/-/g, '_');
                        blockData.settings[key] = content;
                    }
                });

                blocks.push(blockData);
            });

            $.ajax({
                url: esbBuilder.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'esb_save_blocks',
                    nonce: esbBuilder.nonce,
                    post_id: esbBuilder.postId,
                    blocks_data: JSON.stringify(blocks)
                },
                beforeSend: function() {
                    ESBBuilder.showLoader();
                    $('#esb-save-changes').prop('disabled', true);
                },
                success: function(response) {
                    if (response.success) {
                        ESBBuilder.showNotice(esbBuilder.strings.saved || 'Changes saved!', 'success');
                        $('.esb-block-wrapper').removeClass('esb-modified');
                    } else {
                        ESBBuilder.showNotice(esbBuilder.strings.error || 'Error saving changes', 'error');
                    }
                },
                complete: function() {
                    ESBBuilder.hideLoader();
                    $('#esb-save-changes').prop('disabled', false);
                }
            });
        },

        markAsChanged: function() {
            $('#esb-save-changes').addClass('esb-has-changes');
        },

        showLoader: function() {
            if (!$('#esb-loader').length) {
                $('body').append('<div id="esb-loader"><div class="esb-spinner"></div></div>');
            }
            $('#esb-loader').fadeIn(200);
        },

        hideLoader: function() {
            $('#esb-loader').fadeOut(200);
        },

        showNotice: function(message, type) {
            type = type || 'info';
            var $notice = $('<div class="esb-notice esb-notice-' + type + '">' + message + '</div>');
            $('body').append($notice);

            setTimeout(function() {
                $notice.addClass('esb-notice-show');
            }, 100);

            setTimeout(function() {
                $notice.removeClass('esb-notice-show');
                setTimeout(function() {
                    $notice.remove();
                }, 300);
            }, 3000);
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        if ($('body').hasClass('esb-builder-active')) {
            ESBBuilder.init();
        }
    });

})(jQuery);
