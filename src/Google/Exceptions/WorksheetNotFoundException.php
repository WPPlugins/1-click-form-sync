<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\Exceptions;

if (!defined('ABSPATH')) {
    exit;
}

use Exception;

/**
 * Thrown when a worksheet (tab) in a spreadsheet cannot be found.
 */
class WorksheetNotFoundException extends Exception {}
