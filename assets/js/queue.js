/**
 * 1 Click Form Sync Queue Script
 */
window.OneClickFormSync = window.OneClickFormSync || {};

(function(exports, $) {
    'use strict';

    exports.showPayloadModal = function(id) {
        var modal = document.getElementById('oneclickformsync-modal-' + id);
        if (modal) {
            modal.style.display = 'flex';
        }
    };

    exports.hidePayloadModal = function(id) {
        var modal = document.getElementById('oneclickformsync-modal-' + id);
        if (modal) {
            modal.style.display = 'none';
        }
    };

    // Backward compatibility aliases
    window.oneclickformsyncShowPayloadModal = exports.showPayloadModal;
    window.oneclickformsyncHidePayloadModal = exports.hidePayloadModal;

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
