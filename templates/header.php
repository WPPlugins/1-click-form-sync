<?php
/**
 * Admin Header sub-template.
 */
if (!defined('ABSPATH')) {
    exit;
}

$activeTab = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '1-click-form-sync';
?>
<div class="oneclickformsync-admin-wrap">
    <div class="oneclickformsync-header">
        <div>
            <h1><?php esc_html_e('1 Click Form Sync for Elementor Forms, Gravity Forms and all others', '1-click-form-sync'); ?></h1>
            <p><?php esc_html_e('Send Elementor Form submissions to Google Sheets with reliability and security.', '1-click-form-sync'); ?></p>
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            <span class="oneclickformsync-badge oneclickformsync-badge-success">v1.0.0</span>
        </div>
    </div>

    <div class="oneclickformsync-nav-container">
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync' ? 'active' : ''; ?>">
            <?php esc_html_e('Dashboard', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-connections' ? 'active' : ''; ?>">
            <?php esc_html_e('Connections', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-submissions')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-submissions' ? 'active' : ''; ?>">
            <?php esc_html_e('Submissions', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-logs')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-logs' ? 'active' : ''; ?>">
            <?php esc_html_e('Activity Log', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-queue')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-queue' ? 'active' : ''; ?>">
            <?php esc_html_e('Retry Queue', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-wizard')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-wizard' ? 'active' : ''; ?>">
            <?php esc_html_e('Setup Wizard', '1-click-form-sync'); ?>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-status')); ?>" class="oneclickformsync-nav-tab <?php echo $activeTab === '1-click-form-sync-status' ? 'active' : ''; ?>">
            <?php esc_html_e('System Status', '1-click-form-sync'); ?>
        </a>
    </div>
