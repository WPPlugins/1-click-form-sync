<?php
/**
 * System Status View Template.
 */
if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/header.php';
?>

<div class="oneclickformsync-grid" style="grid-template-columns: 2fr 1fr;">
    <!-- System Requirements Checklist -->
    <div>
        <h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('System Requirements Checklist', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-card" style="padding: 24px;">
            <!-- PHP Version -->
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('PHP Version', '1-click-form-sync'); ?></span>
                    <div class="oneclickformsync-status-desc"><?php echo esc_html__('Requires PHP 7.4.0 or higher. Current:', '1-click-form-sync') . ' ' . esc_html($phpVersion); ?></div>
                </div>
                <div>
                    <?php if (version_compare($phpVersion, '7.4.0', '>=')) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Passed', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Failed', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- WordPress Version -->
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('WordPress Version', '1-click-form-sync'); ?></span>
                    <div class="oneclickformsync-status-desc"><?php echo esc_html__('Requires WordPress 6.4.0 or higher. Current:', '1-click-form-sync') . ' ' . esc_html($wpVersion); ?></div>
                </div>
                <div>
                    <?php if (version_compare($wpVersion, '6.4.0', '>=')) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Passed', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Failed', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sodium Extension -->
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('Sodium PHP Extension', '1-click-form-sync'); ?></span>
                    <div class="oneclickformsync-status-desc"><?php esc_html_e('Used for premium symmetric token encryption. Optional fallback available.', '1-click-form-sync'); ?></div>
                </div>
                <div>
                    <?php if ($sodiumActive) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Available', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-warning"><?php esc_html_e('Not Available', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- OpenSSL Extension -->
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('OpenSSL PHP Extension', '1-click-form-sync'); ?></span>
                    <div class="oneclickformsync-status-desc"><?php esc_html_e('Used as fallback encryption (AES-256-GCM).', '1-click-form-sync'); ?></div>
                </div>
                <div>
                    <?php if ($opensslActive) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Available', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Not Available', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Crypto Status Overall -->
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label"><?php esc_html_e('Cryptographic Encryption', '1-click-form-sync'); ?></span>
                    <div class="oneclickformsync-status-desc"><?php esc_html_e('Requires either OpenSSL or Sodium to encrypt token credentials.', '1-click-form-sync'); ?></div>
                </div>
                <div>
                    <?php if ($sodiumActive || $opensslActive) : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-success"><?php esc_html_e('Secure', '1-click-form-sync'); ?></span>
                    <?php else : ?>
                        <span class="oneclickformsync-badge oneclickformsync-badge-error"><?php esc_html_e('Insecure / Disabled', '1-click-form-sync'); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Task Status -->
    <div>
        <h3 style="margin-bottom: 12px; font-weight: 700;"><?php esc_html_e('Background Services', '1-click-form-sync'); ?></h3>
        <div class="oneclickformsync-card" style="padding: 18px;">
            <!-- Cron Job 1 -->
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="font-size: 13px;"><?php esc_html_e('Retry Queue Cron', '1-click-form-sync'); ?></span>
                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">
                        <?php 
                            $next = wp_next_scheduled('oneclickformsync_process_queue');
                            if ($next) {
                                echo esc_html__('Scheduled:', '1-click-form-sync') . ' ' . esc_html(date_i18n(get_option('date_format') . ' ' . get_option('time_format'), $next));
                            } else {
                                esc_html_e('Not scheduled', '1-click-form-sync');
                            }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Cron Job 2 -->
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="font-size: 13px;"><?php esc_html_e('Logs Purge Cron', '1-click-form-sync'); ?></span>
                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">
                        <?php 
                            $nextCleanup = wp_next_scheduled('oneclickformsync_cleanup_logs');
                            if ($nextCleanup) {
                                echo esc_html__('Scheduled:', '1-click-form-sync') . ' ' . esc_html(date_i18n(get_option('date_format') . ' ' . get_option('time_format'), $nextCleanup));
                            } else {
                                esc_html_e('Not scheduled', '1-click-form-sync');
                            }
                        ?>
                    </div>
                </div>
            </div>

            <!-- DB Table Check -->
            <div class="oneclickformsync-status-check">
                <div>
                    <span class="oneclickformsync-status-label" style="font-size: 13px;"><?php esc_html_e('Database Tables Schema', '1-click-form-sync'); ?></span>
                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">
                        <?php 
                            global $wpdb;
                            $t1 = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $wpdb->prefix . 'oneclickformsync_connections'));
                            $t2 = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $wpdb->prefix . 'oneclickformsync_queue'));
                            $t3 = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $wpdb->prefix . 'oneclickformsync_logs'));
                            
                            if ($t1 && $t2 && $t3) {
                                esc_html_e('All custom tables active.', '1-click-form-sync');
                            } else {
                                esc_html_e('Database tables missing!', '1-click-form-sync');
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div> <!-- .oneclickformsync-admin-wrap -->
