<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Document\Document;
use InvalidArgumentException;

final class MimeTypesRule implements ValidationRuleInterface
{
    /**
     * @param list<string> $types
     */
    public function __construct(
        private readonly array $types,
    ) {
        if (empty($types)) {
            throw new InvalidArgumentException("Allowed MIME types is empty!");
        }
    }

    /**
     * @return array|string[]
     */
    public function validate(Document $document): array
    {
        $mimeType = $document->metadata['mimeType'] ?? null;
        if (!$mimeType) {
            return [];
        }

        if (!is_string($mimeType)) {
            return ['Field `mimeType` must be a string.'];
        }

        foreach ($this->types as $allowedType) {
            if (strcasecmp($mimeType, $allowedType) === 0) {
                return [];
            }
        }

        return ["MIME type `{$mimeType}` is not allowed."];
    }
}
