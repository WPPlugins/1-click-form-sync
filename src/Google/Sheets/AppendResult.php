<?php
declare(strict_types=1);


namespace OneClickFormSync\Google\Sheets;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Data Transfer Object representing the result of a Google Sheets write operation.
 */
class AppendResult
{
    private bool $success;
    private ?string $errorCode;
    private ?string $errorMessage;
    private bool $retryable;

    /**
     * AppendResult constructor.
     *
     * @param bool $success
     * @param string|null $errorCode
     * @param string|null $errorMessage
     * @param bool $retryable
     */
    public function __construct(
        bool $success,
        ?string $errorCode = null,
        ?string $errorMessage = null,
        bool $retryable = false
    ) {
        $this->success = $success;
        $this->errorCode = $errorCode;
        $this->errorMessage = $errorMessage;
        $this->retryable = $retryable;
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function isRetryable(): bool
    {
        return $this->retryable;
    }

    /**
     * Create a success result.
     *
     * @return self
     */
    public static function createSuccess(): self
    {
        return new self(true);
    }

    /**
     * Create a failure result.
     *
     * @param string $errorCode
     * @param string $errorMessage
     * @param bool $retryable
     * @return self
     */
    public static function createFailure(
        string $errorCode,
        string $errorMessage,
        bool $retryable
    ): self {
        return new self(false, $errorCode, $errorMessage, $retryable);
    }
}
