<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Document\Document;

final class RequireMetaRule implements ValidationRuleInterface
{
    /**
     * @param list<string> $requiredFields
     */
    public function __construct(private readonly array $requiredFields) {}

    /**
     * @return array|string[]
     */
    public function validate(Document $document): array
    {
        $errors = [];
        foreach ($this->requiredFields as $field) {
            if (!array_key_exists($field, $document->metadata)) {
                $errors[] = "Missing required field `{$field}`.";
            }
        }
        return $errors;
    }
}
