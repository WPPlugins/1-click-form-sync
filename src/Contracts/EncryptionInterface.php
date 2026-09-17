<?php
declare(strict_types=1);


namespace OneClickFormSync\Contracts;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Interface for credential encryption and decryption.
 */
interface EncryptionInterface
{
    /**
     * Encrypt a string value.
     *
     * @param string $value Raw text value.
     * @return string Encrypted base64 representation.
     */
    public function encrypt(string $value): string;

    /**
     * Decrypt an encrypted string value.
     *
     * @param string $value Encrypted base64 representation.
     * @return string Decrypted raw text value.
     */
    public function decrypt(string $value): string;
}
