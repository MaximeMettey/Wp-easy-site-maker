/**
 * Admin JavaScript
 *
 * @package EasySite_Builder
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Add Visual Builder button to post edit screen
        if ($('#post-type-page').length || $('.post-type-page').length) {
            var postId = $('#post_ID').val();
            if (postId) {
                var builderUrl = $('.editor-post-permalink__link').attr('href');
                if (builderUrl) {
                    builderUrl += (builderUrl.indexOf('?') > -1 ? '&' : '?') + 'esb_builder=1';

                    $('.edit-post-header__settings').prepend(
                        '<a href="' + builderUrl + '" class="components-button is-primary" style="margin-right: 8px;">' +
                        '<span class="dashicons dashicons-edit" style="margin-top: 4px;"></span> Visual Builder</a>'
                    );
                }
            }
        }
    });

})(jQuery);
