<?php
/**
 * 1 Click Form Sync Uninstall file.
 * Automatically triggered when the administrator deletes the plugin.
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit; // Exit if not triggered by WordPress uninstallation process.
}

// 1. Remove options.
delete_option('oneclickformsync_google_client_id');
delete_option('oneclickformsync_google_client_secret');
delete_option('oneclickformsync_db_version');
delete_option('oneclickformsync_encryption_salt');

// 2. Remove transients.
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_oneclickformsync_%' OR option_name LIKE '_transient_timeout_oneclickformsync_%'");

// 3. Drop custom database tables.
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}oneclickformsync_connections");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}oneclickformsync_queue");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}oneclickformsync_logs");
