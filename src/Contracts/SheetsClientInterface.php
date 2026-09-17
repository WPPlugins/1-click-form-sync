<?php
declare(strict_types=1);


namespace OneClickFormSync\Contracts;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Google\Sheets\AppendResult;

/**
 * Contract for interacting with the Google Sheets API.
 */
interface SheetsClientInterface
{
    /**
     * Test connection to Google API.
     *
     * @param string $connectionId
     * @return bool True if successful, false otherwise.
     */
    public function testConnection(string $connectionId): bool;

    /**
     * Check if a Spreadsheet ID is valid and accessible.
     *
     * @param string $connectionId
     * @param string $spreadsheetId
     * @return bool True if spreadsheet exists and is accessible.
     */
    public function validateSpreadsheet(
        string $connectionId,
        string $spreadsheetId
    ): bool;

    /**
     * Check if a worksheet exists within the Spreadsheet.
     *
     * @param string $connectionId
     * @param string $spreadsheetId
     * @param string $worksheetName
     * @return bool True if worksheet exists.
     */
    public function validateWorksheet(
        string $connectionId,
        string $spreadsheetId,
        string $worksheetName
    ): bool;

    /**
     * Append a row of data to a specific worksheet.
     *
     * @param string $connectionId
     * @param string $spreadsheetId
     * @param string $worksheetName
     * @param array $row
     * @param bool $createHeaders
     * @param string $headerBgColor
     * @param string $headerFgColor
     * @param bool $headerSticky
     * @return AppendResult
     */
    public function appendRow(
        string $connectionId,
        string $spreadsheetId,
        string $worksheetName,
        array $row,
        bool $createHeaders = false,
        string $headerBgColor = '',
        string $headerFgColor = '',
        bool $headerSticky = false
    ): AppendResult;
}
