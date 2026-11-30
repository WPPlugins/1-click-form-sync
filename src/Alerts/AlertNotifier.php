<?php
declare(strict_types=1);


namespace OneClickFormSync\Alerts;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Connections\Connection;

/**
 * Emails admins when a Google connection breaks or a submission permanently fails to sync.
 * Recipients come from Settings → "Send alerts to". Each alert key is throttled to one email per hour.
 */
class AlertNotifier
{
    public const EMAILS_OPTION  = 'oneclickformsync_alert_emails';
    public const ENABLED_OPTION = 'oneclickformsync_alerts_enabled';

    private const THROTTLE_SECONDS = HOUR_IN_SECONDS;

    /**
     * Saved recipient list (falls back to the site admin email).
     *
     * @return string[]
     */
    public static function getRecipients(): array
    {
        $raw = (string)get_option(self::EMAILS_OPTION, '');
        $emails = self::parseEmails($raw);
        if (empty($emails)) {
            $admin = (string)get_option('admin_email', '');
            if (is_email($admin)) {
                $emails = [$admin];
            }
        }
        return $emails;
    }

    /**
     * Split a comma / newline separated string into valid, unique emails.
     *
     * @return string[]
     */
    public static function parseEmails(string $raw): array
    {
        $parts = preg_split('/[\s,;]+/', $raw) ?: [];
        $emails = [];
        foreach ($parts as $part) {
            $email = sanitize_email($part);
            if ($email !== '' && is_email($email)) {
                $emails[strtolower($email)] = $email;
            }
        }
        return array_values($emails);
    }

    public static function isEnabled(): bool
    {
        return get_option(self::ENABLED_OPTION, '1') === '1';
    }

    /**
     * A connection just moved from working to error / revoked.
     */
    public static function connectionFailed(Connection $connection): void
    {
        $reconnectUrl = admin_url('admin.php?page=1-click-form-sync-connections');
        $subject = sprintf(
            /* translators: 1: connection name, 2: site name */
            __('[%2$s] Google Sheets connection "%1$s" needs attention', '1-click-form-sync'),
            $connection->getName(),
            wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES)
        );

        $lines = [
            __('1 Click Form Sync could not use one of your Google connections. Form submissions will not reach Google Sheets until it is fixed.', '1-click-form-sync'),
            '',
            sprintf(__('Connection: %s', '1-click-form-sync'), $connection->getName()),
            sprintf(__('Google account: %s', '1-click-form-sync'), $connection->getEmail() ?: '-'),
            sprintf(__('Status: %s', '1-click-form-sync'), $connection->getStatus()),
            sprintf(__('Error: %s', '1-click-form-sync'), $connection->getLastError() ?: '-'),
            '',
            __('Fix it: open Connections and click "Reconnect" (or "Refresh Token").', '1-click-form-sync'),
            $reconnectUrl,
            '',
            __('Failed submissions stay in the Retry Queue and can be retried after reconnecting.', '1-click-form-sync'),
        ];

        self::send('connection_' . $connection->getId(), $subject, implode("\n", $lines));
    }

    /**
     * A submission gave up after all retries.
     */
    public static function syncFailed(string $formLabel, string $errorCode, string $errorMessage): void
    {
        $subject = sprintf(
            /* translators: %s: site name */
            __('[%s] A form submission failed to sync to Google Sheets', '1-click-form-sync'),
            wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES)
        );

        $lines = [
            __('A form submission could not be sent to Google Sheets after all retries.', '1-click-form-sync'),
            '',
            sprintf(__('Form: %s', '1-click-form-sync'), $formLabel ?: '-'),
            sprintf(__('Error: %s', '1-click-form-sync'), trim($errorCode . ' ' . $errorMessage)),
            '',
            __('Review and retry it here:', '1-click-form-sync'),
            admin_url('admin.php?page=1-click-form-sync-queue'),
        ];

        self::send('sync_' . md5($errorCode), $subject, implode("\n", $lines));
    }

    /**
     * Send a test email right away (no throttle).
     */
    public static function sendTest(): bool
    {
        $recipients = self::getRecipients();
        if (empty($recipients)) {
            return false;
        }
        return (bool)wp_mail(
            $recipients,
            __('1 Click Form Sync: test alert', '1-click-form-sync'),
            __('Alerts are working. You will get an email here when a Google connection breaks or a submission fails to sync.', '1-click-form-sync')
        );
    }

    private static function send(string $key, string $subject, string $message): void
    {
        if (!self::isEnabled()) {
            return;
        }

        $recipients = self::getRecipients();
        if (empty($recipients)) {
            return;
        }

        $throttleKey = 'oneclickformsync_alert_' . md5($key);
        if (get_transient($throttleKey)) {
            return;
        }
        set_transient($throttleKey, 1, self::THROTTLE_SECONDS);

        wp_mail($recipients, $subject, $message);
    }
}
