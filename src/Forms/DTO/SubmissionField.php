<?php
declare(strict_types=1);


namespace OneClickFormSync\Forms\DTO;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Data Transfer Object representing a single submitted form field.
 */
class SubmissionField
{
    private string $id;
    private string $label;
    private mixed $value;

    /**
     * SubmissionField constructor.
     *
     * @param string $id Field ID.
     * @param string $label Field Label.
     * @param mixed $value Submitted value.
     */
    public function __construct(string $id, string $label, mixed $value)
    {
        $this->id = $id;
        $this->label = $label;
        $this->value = $value;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }
}
