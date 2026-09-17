<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\Exceptions;

if (!defined('ABSPATH')) {
    exit;
}

use Exception;

/**
 * Thrown when a requested Google Spreadsheet is not found.
 */
class SpreadsheetNotFoundException extends Exception {}
