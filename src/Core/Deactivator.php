<?php
declare(strict_types=1);


namespace OneClickFormSync\Core;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Runs deactivation procedures (e.g. clearing scheduled cron jobs).
 */
class Deactivator
{
    /**
     * Run deactivation tasks.
     *
     * @return void
     */
    public static function deactivate(): void
    {
        $timestamp = wp_next_scheduled('oneclickformsync_process_queue');
        if ($timestamp) {
            wp_unschedule_event($timestamp, 'oneclickformsync_process_queue');
        }

        $cleanupTimestamp = wp_next_scheduled('oneclickformsync_cleanup_logs');
        if ($cleanupTimestamp) {
            wp_unschedule_event($cleanupTimestamp, 'oneclickformsync_cleanup_logs');
        }
    }
}
