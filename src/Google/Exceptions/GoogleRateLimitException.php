<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\Exceptions;

if (!defined('ABSPATH')) {
    exit;
}

use Exception;

/**
 * Thrown when Google Sheets API rate limits are hit (HTTP 429).
 */
class GoogleRateLimitException extends Exception {}
