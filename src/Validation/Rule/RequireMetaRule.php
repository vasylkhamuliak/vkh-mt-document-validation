<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Document\Document;

final class RequireMetaRule implements ValidationRuleInterface
{
    /**
     * @inheritDoc
     */
    public function validate(Document $document): array
    {
        $errors = [];
        var_dump($document);
        return $errors;
    }
}
