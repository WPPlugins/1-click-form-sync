<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\Exceptions;

if (!defined('ABSPATH')) {
    exit;
}

use Exception;

/**
 * Thrown when the connection doesn't have permissions to write to/read the sheet.
 */
class PermissionDeniedException extends Exception {}
