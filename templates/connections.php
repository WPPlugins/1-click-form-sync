<?php
/**
 * Connections View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<!-- Alerts Handling -->
<?php if (isset($_GET['oneclickformsync_oauth_success'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-success">
        <p><strong><?php esc_html_e('Success!', '1-click-form-sync'); ?></strong> <?php esc_html_e('Google Account connected successfully.', '1-click-form-sync'); ?></p>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_oauth_error'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-error">
        <p>
            <strong><?php esc_html_e('Connection Failed!', '1-click-form-sync'); ?></strong> 
            <?php 
                $errType = sanitize_text_field($_GET['oneclickformsync_oauth_error']);
                $errMsg = isset($_GET['oneclickformsync_oauth_msg']) ? sanitize_text_field(urldecode($_GET['oneclickformsync_oauth_msg'])) : '';
                printf(
                    '%s (%s)',
                    esc_html__('Google authentication failed. Please make sure your credentials and redirect URIs match.', '1-click-form-sync'),
                    esc_html($errType . ($errMsg ? ': ' . $errMsg : ''))
                );
            ?>
        </p>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_deleted'])) : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-success">
        <p><?php esc_html_e('Google connection removed successfully.', '1-click-form-sync'); ?></p>
    </div>
<?php endif; ?>

<?php if (isset($_GET['oneclickformsync_error']) && $_GET['oneclickformsync_error'] === 'missing_credentials') : ?>
    <div class="oneclickformsync-alert oneclickformsync-alert-error">
        <p>
            <strong><?php esc_html_e('Credentials Missing!', '1-click-form-sync'); ?></strong> 
            <?php 
                printf(
                    '%s <a href="%s">%s</a>.',
                    esc_html__('Please enter your Google OAuth Client ID and Client Secret in the', '1-click-form-sync'),
                    esc_url(admin_url('admin.php?page=1-click-form-sync-settings')),
                    esc_html__('Settings page', '1-click-form-sync')
                );
            ?>
        </p>
    </div>
<?php endif; ?>

<div class="oneclickformsync-grid" style="grid-template-columns: 2fr 1fr;">
    <!-- Active Connections Table -->
    <div>
        <h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Connected Accounts', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-table-wrap">
            <table class="oneclickformsync-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Connection Name', '1-click-form-sync'); ?></th>
                        <th><?php esc_html_e('Email Address', '1-click-form-sync'); ?></th>
                        <th><?php esc_html_e('Status', '1-click-form-sync'); ?></th>
                        <th><?php esc_html_e('Last Success', '1-click-form-sync'); ?></th>
                        <th><?php esc_html_e('Actions', '1-click-form-sync'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($connections)) : ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px;">
                                <?php esc_html_e('No Google accounts connected yet.', '1-click-form-sync'); ?>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($connections as $conn) : ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($conn->getName()); ?></strong><br>
                                    <span style="font-size: 11px; color: var(--text-muted);">ID: <?php echo esc_html($conn->getId()); ?></span>
                                </td>
                                <td><?php echo esc_html($conn->getEmail() ?: __('Unknown Account', '1-click-form-sync')); ?></td>
                                <td>
                                    <?php if ($conn->getStatus() === 'active') : ?>
                                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Connected', '1-click-form-sync'); ?></span>
                                    <?php elseif ($conn->getStatus() === 'revoked') : ?>
                                        <span class="oneclickformsync-badge oneclickformsync-badge-error" title="<?php echo esc_attr($conn->getLastError() ?: ''); ?>"><?php esc_html_e('Revoked', '1-click-form-sync'); ?></span>
                                    <?php else : ?>
                                        <span class="oneclickformsync-badge oneclickformsync-badge-warning" title="<?php echo esc_attr($conn->getLastError() ?: ''); ?>"><?php esc_html_e('Error', '1-click-form-sync'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span style="font-size: 11px; color: var(--text-muted);">
                                        <?php echo esc_html($conn->getLastSuccessAt() ?: __('Never synced', '1-click-form-sync')); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                        $deleteUrl = wp_nonce_url(
                                            add_query_arg('oneclickformsync_delete_connection', $conn->getId(), admin_url('admin.php?page=1-click-form-sync-connections')),
                                            'oneclickformsync_delete_connection_action_' . $conn->getId()
                                        );
                                    ?>
                                    <a href="<?php echo esc_url($deleteUrl); ?>" class="oneclickformsync-btn oneclickformsync-btn-danger" style="padding: 4px 8px; font-size: 11px;" onclick="return confirm('<?php esc_attr_e('Are you sure you want to disconnect this account?', '1-click-form-sync'); ?>');">
                                        <?php esc_html_e('Disconnect', '1-click-form-sync'); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Connection Panel -->
    <div>
        <h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Add New Connection', '1-click-form-sync'); ?></h3>
        
        <!-- One-Click Connect Card -->
        <div class="oneclickformsync-card" style="margin-bottom: 20px; border-left: 4px solid var(--primary);">
            <h4 style="margin-top: 0; margin-bottom: 8px; font-weight: 600; color: var(--primary);"><?php esc_html_e('One-Click Connect (Recommended)', '1-click-form-sync'); ?></h4>
            <p style="color: var(--text-muted); font-size: 12px; margin-bottom: 12px; line-height: 1.4;">
                <?php esc_html_e('Instantly authorize your Google account. No Client IDs or Developer project configuration required.', '1-click-form-sync'); ?>
            </p>
            <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="oneclickformsync-card-form">
                <?php wp_nonce_field('oneclickformsync_add_connection_action'); ?>
                <input type="hidden" name="oneclickformsync_connect_proxy" value="1">
                
                <label for="connection_name_proxy" style="font-weight: 500; font-size: 12px; display: block; margin-bottom: 4px;"><?php esc_html_e('Connection Name', '1-click-form-sync'); ?></label>
                <input type="text" name="connection_name" id="connection_name_proxy" class="oneclickformsync-input" placeholder="e.g. My Personal Account" required>
                
                <div style="margin-top: 12px; display: flex; align-items: flex-start; gap: 8px;">
                    <input type="checkbox" id="oneclickformsync_proxy_consent" required style="margin-top: 3px;">
                    <label for="oneclickformsync_proxy_consent" style="font-size: 11px; color: var(--text-muted); line-height: 1.3; cursor: pointer;">
                        <?php esc_html_e('I consent to connecting to Google Sheets API and the Fecto Digital authorization redirect proxy server for authentication and synchronization.', '1-click-form-sync'); ?>
                    </label>
                </div>

                <button type="submit" name="oneclickformsync_add_connection" class="oneclickformsync-btn oneclickformsync-btn-primary" style="width: 100%; margin-top: 10px;">
                    <?php esc_html_e('Connect Google Account', '1-click-form-sync'); ?>
                </button>
            </form>
        </div>

        <!-- Custom Developer Credentials Card -->
        <div class="oneclickformsync-card" style="background: #fafafa;">
            <h4 style="margin-top: 0; margin-bottom: 0; font-weight: 600; cursor: pointer; font-size: 13px;" onclick="document.getElementById('oneclickformsync-custom-creds-block').style.display = document.getElementById('oneclickformsync-custom-creds-block').style.display === 'none' ? 'block' : 'none';">
                <?php esc_html_e('Advanced: Custom Credentials ▾', '1-click-form-sync'); ?>
            </h4>
            <div id="oneclickformsync-custom-creds-block" style="display: none; margin-top: 12px; border-top: 1px dashed var(--border-color); padding-top: 10px;">
                <?php if (empty($clientId) || empty($clientSecret)) : ?>
                    <p style="color: var(--text-muted); font-size: 12px; line-height: 1.4; margin-bottom: 12px;">
                        <?php esc_html_e('Use your own Google Cloud Console Client ID and Client Secret.', '1-click-form-sync'); ?>
                    </p>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-settings')); ?>" class="oneclickformsync-btn oneclickformsync-btn-secondary" style="width: 100%; text-align: center; font-size: 12px;">
                        <?php esc_html_e('Configure Custom Credentials', '1-click-form-sync'); ?>
                    </a>
                <?php else : ?>
                    <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=1-click-form-sync-connections')); ?>" class="oneclickformsync-card-form">
                        <?php wp_nonce_field('oneclickformsync_add_connection_action'); ?>
                        
                        <label for="connection_name_custom" style="font-weight: 500; font-size: 12px; display: block; margin-bottom: 4px;"><?php esc_html_e('Connection Name', '1-click-form-sync'); ?></label>
                        <input type="text" name="connection_name" id="connection_name_custom" class="oneclickformsync-input" placeholder="e.g. Custom GCP Project" required>
                        
                        <div style="margin-top: 12px; display: flex; align-items: flex-start; gap: 8px;">
                            <input type="checkbox" id="oneclickformsync_custom_consent" required style="margin-top: 3px;">
                            <label for="oneclickformsync_custom_consent" style="font-size: 11px; color: var(--text-muted); line-height: 1.3; cursor: pointer;">
                                <?php esc_html_e('I consent to connecting to Google Sheets API for authentication and synchronization.', '1-click-form-sync'); ?>
                            </label>
                        </div>

                        <button type="submit" name="oneclickformsync_add_connection" class="oneclickformsync-btn oneclickformsync-btn-secondary" style="width: 100%; margin-top: 10px; font-size: 12px;">
                            <?php esc_html_e('Connect with Custom Credentials', '1-click-form-sync'); ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
