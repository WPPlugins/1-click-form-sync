<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\Exceptions;

if (!defined('ABSPATH')) {
    exit;
}

use Exception;

/**
 * Thrown when Google (or the token proxy) could not be reached or answered with a temporary
 * server error (timeouts, 5xx). Temporary: the submission should be retried, the connection is fine.
 */
class GoogleNetworkException extends Exception {}
