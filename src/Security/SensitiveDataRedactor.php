<?php
declare(strict_types=1);


namespace OneClickFormSync\Security;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Redacts tokens, client secrets, and full spreadsheet IDs from public logs/views.
 */
class SensitiveDataRedactor
{
    /**
     * Mask Google Spreadsheet ID, leaving only the outer boundaries.
     *
     * @param string $id
     * @return string Masked ID.
     */
    public function maskSpreadsheetId(string $id): string
    {
        $id = trim($id);
        $length = strlen($id);

        if ($length <= 8) {
            return '...';
        }

        return substr($id, 0, 4) . '...' . substr($id, -4);
    }

    /**
     * Redact API tokens and secret credentials from text messages/JSON outputs.
     *
     * @param string $message
     * @return string Cleaned string.
     */
    public function redactSecrets(string $message): string
    {
        // Redact Google OAuth access token prefix.
        $message = (string)preg_replace('/ya29\.[a-zA-Z0-9_\-]+/', '[REDACTED_ACCESS_TOKEN]', $message);

        // Redact key JSON fields.
        $message = (string)preg_replace('/"refresh_token"\s*:\s*"[^"]*"/', '"refresh_token":"[REDACTED]"', $message);
        $message = (string)preg_replace('/"access_token"\s*:\s*"[^"]*"/', '"access_token":"[REDACTED]"', $message);
        $message = (string)preg_replace('/"client_secret"\s*:\s*"[^"]*"/', '"client_secret":"[REDACTED]"', $message);

        return $message;
    }
}
