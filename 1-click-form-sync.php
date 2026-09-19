<?php
/**
 * Plugin Name: 1 Click Form Sync for Elementor Forms, Gravity Forms and all others
 * Plugin URI:  https://taj.fectodigital.com/1-click-form-sync/
 * Description: Automatically sync Elementor Pro Forms, WPForms, Gravity Forms and all others to Google Sheets in real-time. Features 1-click Google authorization, automatic field mapping, custom field column layouts, background retry queue, and formula injection security.
 * Version:     1.0.4
 * Author:      Tajamal H.
 * Author URI:  https://taj.fectodigital.com/
 * License:     GPL-2.0+
 * Text Domain: 1-click-form-sync
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires WP:  5.8
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Load Composer Autoloader if available, or fallback to native PSR-4 autoloader.
$autoloader = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoloader)) {
    require_once $autoloader;
} else {
    spl_autoload_register(function (string $class): void {
        $prefix = 'OneClickFormSync\\';
        if (strpos($class, $prefix) !== 0) {
            return;
        }
        $relativeClass = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    });
}

// Register custom cron schedule filter.
add_filter('cron_schedules', function (array $schedules): array {
    if (!isset($schedules['oneclickformsync_five_minutes'])) {
        $schedules['oneclickformsync_five_minutes'] = [
            'interval' => 300,
            'display'  => __('Every 5 Minutes', '1-click-form-sync'),
        ];
    }
    return $schedules;
});

// Register activation and deactivation hooks.
register_activation_hook(__FILE__, [\OneClickFormSync\Core\Activator::class, 'activate']);
register_deactivation_hook(__FILE__, [\OneClickFormSync\Core\Deactivator::class, 'deactivate']);

// Add custom action links under plugin title on Plugins page (Settings | Setup Wizard).
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function (array $links): array {
    $custom_links = [
        '<a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-settings')) . '">' . esc_html__('Settings', '1-click-form-sync') . '</a>',
        '<a href="' . esc_url(admin_url('admin.php?page=1-click-form-sync-wizard')) . '">' . esc_html__('Setup Wizard', '1-click-form-sync') . '</a>',
    ];
    return array_merge($custom_links, $links);
});

// Add custom row meta links on Plugins page (Suggest a Feature | Support).
add_filter('plugin_row_meta', function (array $links, string $file): array {
    if ($file === plugin_basename(__FILE__)) {
        $links[] = '<a href="' . esc_url('https://wordpress.org/support/plugin/1-click-form-sync/') . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Suggest a Feature', '1-click-form-sync') . '</a>';
        $links[] = '<a href="' . esc_url('https://wordpress.org/support/plugin/1-click-form-sync/') . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Support', '1-click-form-sync') . '</a>';
    }
    return $links;
}, 10, 2);

// Initialize and run the plugin.
add_action('plugins_loaded', function (): void {
    $container = new \OneClickFormSync\Core\Container();
    $plugin = new \OneClickFormSync\Core\Plugin($container);
    $plugin->run();
});
