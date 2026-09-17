/**
 * 1 Click Form Sync Submissions Script
 */
window.OneClickFormSync = window.OneClickFormSync || {};

(function(exports, $) {
    'use strict';

    exports.showSubmissionModal = function(id) {
        var modal = document.getElementById('oneclickformsync-sub-modal-' + id);
        if (modal) {
            modal.style.display = 'flex';
        }
    };

    exports.hideSubmissionModal = function(id) {
        var modal = document.getElementById('oneclickformsync-sub-modal-' + id);
        if (modal) {
            modal.style.display = 'none';
        }
    };

    // Backward compatibility aliases
    window.oneclickformsyncShowSubmissionModal = exports.showSubmissionModal;
    window.oneclickformsyncHideSubmissionModal = exports.hideSubmissionModal;

    $(document).ready(function() {
        $(window).on('click', function(e) {
            if ($(e.target).hasClass('oneclickformsync-modal-overlay')) {
                $(e.target).css('display', 'none');
            }
        });

        $(document).on('toggle', '.oneclickformsync-payload-details', function() {
            var $details = $(this);
            var $hint = $details.find('.oneclickformsync-payload-hint');
            if ($details.prop('open')) {
                $hint.text('Click to collapse');
            } else {
                $hint.text('Click to expand');
            }
        });
    });

})(window.OneClickFormSync, jQuery);
