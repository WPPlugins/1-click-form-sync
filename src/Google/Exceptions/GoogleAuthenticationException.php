<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\Exceptions;

if (!defined('ABSPATH')) {
    exit;
}

use Exception;

/**
 * Thrown when Google OAuth or credential validation fails.
 */
class GoogleAuthenticationException extends Exception {}
