<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\OAuth;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handles state validation and CSRF protection for OAuth callback redirects.
 */
class OAuthStateManager
{
    /**
     * Prefix for state transients.
     */
    private const STATE_TRANSIENT_PREFIX = 'oneclickformsync_oauth_state_';

    /**
     * Generate a cryptographically secure state parameter and store it in a transient.
     *
     * @param string $connectionId Connection ID this state is linked to.
     * @return string Generated state.
     */
    public function generateState(string $connectionId): string
    {
        $random = bin2hex(random_bytes(16));
        $state = $random . '.' . $connectionId;

        // Store state in a transient for 15 minutes.
        set_transient(self::STATE_TRANSIENT_PREFIX . $state, $connectionId, 900);

        return $state;
    }

    /**
     * Verify that a redirect state is valid and return the associated Connection ID.
     * Clears the state transient after verification to prevent reuse.
     *
     * @param string $state
     * @return string|null Connection ID if valid, null otherwise.
     */
    public function verifyState(string $state): ?string
    {
        $transientKey = self::STATE_TRANSIENT_PREFIX . $state;
        $connectionId = get_transient($transientKey);

        if ($connectionId !== false) {
            delete_transient($transientKey);
            return (string)$connectionId;
        }

        return null;
    }
}
