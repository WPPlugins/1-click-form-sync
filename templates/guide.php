<?php
/**
 * Setup Guide View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';

$activeProvider = isset($activeProvider) ? $activeProvider : 'forminator';
if (!in_array($activeProvider, ['forminator', 'wpforms', 'elementor'], true)) {
    $activeProvider = 'forminator';
}
?>

<!-- Top Guide Header Card -->
<div class="oneclickformsync-card" style="margin-bottom: 24px;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 6px 0; color: var(--text-main);">
                <?php esc_html_e('Form Integration & Setup Guides', '1-click-form-sync'); ?>
            </h3>
            <p style="color: var(--text-muted); font-size: 13px; margin: 0; line-height: 1.5;">
                <?php esc_html_e('Step-by-step instructions on connecting your favorite WordPress form builder to Google Sheets.', '1-click-form-sync'); ?>
            </p>
        </div>

        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-settings')); ?>" class="oneclickformsync-btn oneclickformsync-btn-secondary" style="font-size: 12px; gap: 6px;">
            &larr; <?php esc_html_e('Back to Settings', '1-click-form-sync'); ?>
        </a>
    </div>

    <!-- Provider Guide Tabs -->
    <div style="display: flex; gap: 8px; margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 16px; flex-wrap: wrap;">
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-guide&provider=forminator')); ?>" class="oneclickformsync-btn <?php echo $activeProvider === 'forminator' ? 'oneclickformsync-btn-primary' : 'oneclickformsync-btn-secondary'; ?>" style="font-size: 12px; padding: 6px 16px;">
            <?php esc_html_e('Forminator Guide', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-guide&provider=wpforms')); ?>" class="oneclickformsync-btn <?php echo $activeProvider === 'wpforms' ? 'oneclickformsync-btn-primary' : 'oneclickformsync-btn-secondary'; ?>" style="font-size: 12px; padding: 6px 16px;">
            <?php esc_html_e('WPForms Guide', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-guide&provider=elementor')); ?>" class="oneclickformsync-btn <?php echo $activeProvider === 'elementor' ? 'oneclickformsync-btn-primary' : 'oneclickformsync-btn-secondary'; ?>" style="font-size: 12px; padding: 6px 16px;">
            <?php esc_html_e('Elementor Pro Guide', '1-click-form-sync'); ?>
        </a>
    </div>
</div>

<!-- FORMINATOR GUIDE CONTENT -->
<?php if ($activeProvider === 'forminator') : ?>
<div class="oneclickformsync-card">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
        <div style="width: 36px; height: 36px; border-radius: 10px; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px;">
            F
        </div>
        <div>
            <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-main);"><?php esc_html_e('How to Connect Forminator Forms to Google Sheets', '1-click-form-sync'); ?></h4>
            <span style="font-size: 12px; color: var(--text-muted);"><?php esc_html_e('Automated real-time entry sync for WPMU DEV Forminator', '1-click-form-sync'); ?></span>
        </div>
    </div>

    <!-- Important Notice Callout Box -->
    <div style="background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 12px; padding: 14px 16px; margin-bottom: 20px; display: flex; gap: 12px; align-items: start;">
        <div style="color: #4f46e5; flex-shrink: 0; margin-top: 2px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
        </div>
        <div style="font-size: 13px; color: #3730a3; line-height: 1.5;">
            <strong><?php esc_html_e('Important Note on Forminator\'s "Integrations" Tab:', '1-click-form-sync'); ?></strong><br>
            <?php esc_html_e('You do NOT need to see or connect anything inside Forminator\'s built-in "Integrations" tab shown in your screenshot! 1-Click Form Sync works automatically via direct WordPress submission hooks in the background.', '1-click-form-sync'); ?>
        </div>
    </div>

    <!-- Step 1 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">1</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Connect a Google Account', '1-click-form-sync'); ?></h4>
            <p>
                <?php echo esc_html__('First, make sure you have authorized at least one Google Account under', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-connections')) . '"><strong>' . esc_html__('1 Click Form Sync -> Connections', '1-click-form-sync') . '</strong></a>. ' . esc_html__('Click "Connect Google Account" for 10-second setup.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 2 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">2</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Enable Forminator Integration in Settings', '1-click-form-sync'); ?></h4>
            <p>
                <?php echo esc_html__('Go to', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-settings')) . '"><strong>' . esc_html__('1 Click Form Sync -> Settings', '1-click-form-sync') . '</strong></a> ' . esc_html__('and ensure the toggle for', '1-click-form-sync') . ' <strong>Forminator</strong> ' . esc_html__('is switched ON.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 3 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">3</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Open your Form in Forminator Builder', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('In your WordPress admin sidebar menu, click on Forminator -> Forms. Locate the form you want to sync with Google Sheets and click Edit.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 4 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">4</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Navigate to Integrations Panel', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Inside the Forminator Form Builder, look at the left sidebar settings navigation and select "Integrations" (or "Settings" -> "Integrations").', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 5 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">5</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Activate Google Sheets Sync for this Form', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Click on "1 Click Form Sync / Google Sheets". Choose your connected Google Account, paste your target Google Sheet URL (or Spreadsheet ID), and enter your worksheet tab name (e.g. Sheet1).', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 6 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">6</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Save Form & Test Submission', '1-click-form-sync'); ?></h4>
            <p>
                <?php echo esc_html__('Click Publish or Update to save your Forminator form. Submit a test entry on your site and view your Google Sheet. You can monitor live sync status on the', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-submissions')) . '"><strong>' . esc_html__('Submissions', '1-click-form-sync') . '</strong></a> ' . esc_html__('page.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- WPFORMS GUIDE CONTENT -->
<?php if ($activeProvider === 'wpforms') : ?>
<div class="oneclickformsync-card">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
        <div style="width: 36px; height: 36px; border-radius: 10px; background: #ffedd5; color: #c2410c; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px;">
            W
        </div>
        <div>
            <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-main);"><?php esc_html_e('How to Connect WPForms to Google Sheets', '1-click-form-sync'); ?></h4>
            <span style="font-size: 12px; color: var(--text-muted);"><?php esc_html_e('Step-by-step setup guide for WPForms (Lite & Pro)', '1-click-form-sync'); ?></span>
        </div>
    </div>

    <!-- Step 1 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">1</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Link Google Account', '1-click-form-sync'); ?></h4>
            <p>
                <?php echo esc_html__('Authorize your Google Account under', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-connections')) . '"><strong>' . esc_html__('Connections', '1-click-form-sync') . '</strong></a>.'; ?>
            </p>
        </div>
    </div>

    <!-- Step 2 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">2</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Enable WPForms in Settings', '1-click-form-sync'); ?></h4>
            <p>
                <?php echo esc_html__('Ensure WPForms is switched ON in', '1-click-form-sync') . ' <a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-settings')) . '"><strong>' . esc_html__('Settings', '1-click-form-sync') . '</strong></a>.'; ?>
            </p>
        </div>
    </div>

    <!-- Step 3 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">3</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Edit your WPForm', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Go to WPForms -> All Forms in WordPress admin and click Edit on your form.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 4 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">4</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Configure Google Sheets Settings', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('In the form builder left navigation panel, click Settings -> Google Sheets Sync. Select your Google Connection, paste your Sheet URL, and set the Worksheet tab name.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 5 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">5</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Save & Verify', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Click Save in WPForms. Any new form submission will instantly sync to your Google Sheet!', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ELEMENTOR PRO GUIDE CONTENT -->
<?php if ($activeProvider === 'elementor') : ?>
<div class="oneclickformsync-card">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
        <div style="width: 36px; height: 36px; border-radius: 10px; background: #fce7f3; color: #be185d; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px;">
            E
        </div>
        <div>
            <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-main);"><?php esc_html_e('How to Connect Elementor Pro Forms to Google Sheets', '1-click-form-sync'); ?></h4>
            <span style="font-size: 12px; color: var(--text-muted);"><?php esc_html_e('Step-by-step setup guide for Elementor Pro Form widget', '1-click-form-sync'); ?></span>
        </div>
    </div>

    <!-- Step 1 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">1</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Open Page in Elementor', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Open the page containing your Elementor Pro Form in the Elementor visual editor.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 2 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">2</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Add "Google Sheets" to Actions After Submit', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Click on your Form widget. In the left panel, expand "Actions After Submit", click "+", and select "Google Sheets".', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 3 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">3</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Configure Google Sheets Section', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Expand the new "Google Sheets" panel that appears below Actions After Submit. Select your Google Connection, paste your Google Sheet URL, and enter your tab name (e.g. Sheet1).', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>

    <!-- Step 4 -->
    <div class="oneclickformsync-guide-step">
        <div class="oneclickformsync-guide-num">4</div>
        <div class="oneclickformsync-guide-text">
            <h4><?php esc_html_e('Update Page & Test Sync', '1-click-form-sync'); ?></h4>
            <p>
                <?php esc_html_e('Click Update in Elementor. Submit a test entry on your live page and open your Google Sheet to verify the new row!', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>
</div>
<?php endif; ?>

</div> <!-- .oneclickformsync-admin-wrap -->
