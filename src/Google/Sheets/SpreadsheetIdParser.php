<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\Sheets;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Parses and extracts Google Spreadsheet IDs from raw strings or URLs.
 */
class SpreadsheetIdParser
{
    /**
     * Parse the spreadsheet ID from a URL or raw ID string.
     *
     * @param string $input URL or raw spreadsheet ID.
     * @return string Extracted spreadsheet ID, or empty string if invalid.
     */
    public function parse(string $input): string
    {
        $input = trim($input);

        // Match Google Spreadsheets URL format: /spreadsheets/d/{ID}/
        if (preg_match('/\/spreadsheets\/d\/([a-zA-Z0-9-_]+)/', $input, $matches)) {
            return $matches[1];
        }

        // If it's a raw spreadsheet ID, validate its format.
        if (preg_match('/^[a-zA-Z0-9-_]+$/', $input)) {
            return $input;
        }

        return '';
    }
}
