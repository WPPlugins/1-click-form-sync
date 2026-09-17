<?php
/**
 * Settings View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<!-- Alerts Handling -->
<?php if (isset($_GET['oneclickformsync_updated'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-success">
        <p><?php esc_html_e('Settings saved successfully.', '1-click-form-sync'); ?></p>
    </div>
<?php endif; ?>

<div class="oneclickformsync-grid" style="grid-template-columns: 2fr 1fr;">
    <!-- Credentials Form -->
    <div>
        <h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Google API Configuration', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-card">
            <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-settings')); ?>" class="oneclickformsync-card-form">
                <?php wp_nonce_field('oneclickformsync_save_settings_action'); ?>
                
                <label for="client_id"><?php esc_html_e('Google Client ID', '1-click-form-sync'); ?></label>
                <input type="text" name="client_id" id="client_id" class="oneclickformsync-input" value="<?php echo esc_attr($clientId); ?>" placeholder="e.g. 123456789-abc.apps.googleusercontent.com" required>
                
                <label for="client_secret"><?php esc_html_e('Google Client Secret', '1-click-form-sync'); ?></label>
                <input type="password" name="client_secret" id="client_secret" class="oneclickformsync-input" value="<?php echo esc_attr($clientSecret); ?>" placeholder="e.g. GOCSPX-abc123xyz" required>
                
                <button type="submit" name="oneclickformsync_save_settings" class="oneclickformsync-btn oneclickformsync-btn-primary">
                    <?php esc_html_e('Save Settings', '1-click-form-sync'); ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Redirect URL Help Card -->
    <div>
        <h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Authorized Redirect URI', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-card">
            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 15px;">
                <?php esc_html_e('You must whitelist this exact URL in your Google Cloud Console under APIs & Services -> Credentials -> Authorized redirect URIs:', '1-click-form-sync'); ?>
            </p>
            <div style="background-color: #f3f4f6; border: 1px solid var(--border-color); padding: 12px; border-radius: 4px; font-family: monospace; font-size: 11px; word-break: break-all; select: all; cursor: pointer;" onclick="document.getSelection().selectAllChildren(this);" title="<?php esc_attr_e('Click to select all', '1-click-form-sync'); ?>">
                <?php echo esc_html($redirectUrl); ?>
            </div>
            <p style="font-size: 11px; color: var(--text-muted); margin-top: 10px; line-height: 1.4;">
                <?php esc_html_e('Without this exact whitelist, Google will return a redirect_uri_mismatch error during authorization.', '1-click-form-sync'); ?>
            </p>
        </div>
    </div>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
