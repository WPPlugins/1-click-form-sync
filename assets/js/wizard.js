/**
 * 1 Click Form Sync Setup Wizard Script
 */
window.OneClickFormSync = window.OneClickFormSync || {};

(function(exports) {
    'use strict';

    exports.wizardStep = 1;

    exports.moveWizard = function(dir) {
        var newStep = exports.wizardStep + dir;
        if (newStep < 1 || newStep > 3) {
            if (newStep === 4 && typeof oneclickformsyncWizardParams !== 'undefined') {
                window.location.href = oneclickformsyncWizardParams.dashboardUrl;
            }
            return;
        }

        // Toggle active content divs
        var currentContent = document.getElementById('oneclickformsync-step-content-' + exports.wizardStep);
        var nextContent = document.getElementById('oneclickformsync-step-content-' + newStep);
        if (currentContent) currentContent.style.display = 'none';
        if (nextContent) nextContent.style.display = 'block';

        // Toggle steps visual nodes classes
        var currentNode = document.getElementById('oneclickformsync-node-' + exports.wizardStep);
        var nextNode = document.getElementById('oneclickformsync-node-' + newStep);
        if (currentNode) currentNode.classList.remove('active');
        if (nextNode) nextNode.classList.add('active');

        // Update numbers styles
        var nodes = document.querySelectorAll('.oneclickformsync-step-node');
        nodes.forEach(function(node, index) {
            var numSpan = node.querySelector('.step-number');
            if (!numSpan) return;
            if (index + 1 <= newStep) {
                numSpan.style.background = 'var(--primary)';
                numSpan.style.borderColor = 'var(--primary)';
                numSpan.style.color = '#fff';
            } else {
                numSpan.style.background = '#fff';
                numSpan.style.borderColor = '#cbd5e0';
                numSpan.style.color = '#718096';
            }
        });

        // Update line width percentage
        var progressLine = document.getElementById('oneclickformsync-progress-line');
        if (progressLine) {
            var progressPercent = (newStep - 1) * 37.5;
            progressLine.style.width = progressPercent + '%';
        }

        // Update state step index
        exports.wizardStep = newStep;

        // Toggle buttons visibility
        var prevBtn = document.getElementById('oneclickformsync-btn-wizard-prev');
        var nextBtn = document.getElementById('oneclickformsync-btn-wizard-next');

        if (prevBtn) {
            prevBtn.style.visibility = (exports.wizardStep === 1) ? 'hidden' : 'visible';
        }
        
        if (nextBtn && typeof oneclickformsyncWizardParams !== 'undefined') {
            if (exports.wizardStep === 3) {
                nextBtn.innerHTML = oneclickformsyncWizardParams.finishText;
            } else {
                nextBtn.innerHTML = oneclickformsyncWizardParams.nextText + ' &rarr;';
            }
        }
    };

    // Backward compatibility global alias
    window.oneclickformsyncMoveWizard = exports.moveWizard;

})(window.OneClickFormSync);
