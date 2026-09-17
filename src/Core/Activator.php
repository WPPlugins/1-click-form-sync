<?php
declare(strict_types=1);


namespace OneClickFormSync\Core;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Database\DatabaseManager;

/**
 * Runs activation procedures (e.g., database schema creation, cron scheduling).
 */
class Activator
{
    /**
     * Run activation tasks.
     *
     * @return void
     */
    public static function activate(): void
    {
        // Instantiating a temporary container to execute database installer
        $container = new Container();
        $dbManager = new DatabaseManager();
        $dbManager->install();

        // Register custom cron schedule filter before scheduling
        // Note: WP cron schedule registration must be active in normal flow as well.
        if (!wp_next_scheduled('oneclickformsync_process_queue')) {
            wp_schedule_event(time(), 'oneclickformsync_five_minutes', 'oneclickformsync_process_queue');
        }

        // Set option to redirect to Setup Wizard on next page load
        update_option('oneclickformsync_show_wizard_on_activation', '1');
    }
}
