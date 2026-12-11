<?php

namespace App\Validation;

class DocValidationResult
{
    /**
     * @param array $errors
     */
    public function __construct(
        public readonly array $errors = [],
    ) {}

    public function isValid(): bool
    {
        return $this->errors === [];
    }
}
