<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Document\Document;
use InvalidArgumentException;

final class DocumentMaxSizeRule implements ValidationRuleInterface
{
    public function __construct(
        private readonly int $maxSizeInBytes,
    ) {
        if ($maxSizeInBytes <= 0) {
            throw new InvalidArgumentException(
                "Wrong max size. Max document size must be greater than 0, got {$maxSizeInBytes}.",
            );
        }
    }

    public function validate(Document $document): array
    {
        $documentContentSize = strlen($document->content);
        if ($documentContentSize <= $this->maxSizeInBytes) {
            return [];
        } else {
            $validationMessage  = "Document content size is {$documentContentSize} bytes. ";
            $validationMessage .= "It's exceeds the limit of {$this->maxSizeInBytes} bytes.";
            return [$validationMessage];
        }
    }
}
