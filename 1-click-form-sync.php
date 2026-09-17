<?php
/**
 * Plugin Name: 1 Click Form Sync for Elementor Forms, Gravity Forms and all others
 * Plugin URI:  https://taj.fectodigital.com/1-click-form-sync/
 * Description: Connects Elementor Pro Forms, Gravity Forms and all others to Google Sheets.
 * Version:     1.0.0
 * Author:      Tajamal H.
 * Author URI:  https://taj.fectodigital.com/
 * License:     GPL-2.0+
 * Text Domain: 1-click-form-sync
 * Domain Path: /languages
 * Requires PHP: 8.0
 * Requires WP:  6.4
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

// Initialize and run the plugin.
add_action('plugins_loaded', function (): void {
    $container = new \OneClickFormSync\Core\Container();
    $plugin = new \OneClickFormSync\Core\Plugin($container);
    $plugin->run();
});
