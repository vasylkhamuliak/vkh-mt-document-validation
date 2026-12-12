<?php

declare(strict_types=1);

namespace App\Validation;

use App\Document\Document;
use App\Tenant\TenantRuleInterface;

final class DocumentValidation
{
    public function __construct(
        private readonly TenantRuleInterface $ruleProvider,
    ) {}

    public function validate(Document $document): DocumentValidationResult
    {
        $errors = [];
        $rules = $this->ruleProvider->rulesFor($document->tenantId);
        foreach ($rules as $rule) {
            foreach ($rule->validate($document) as $error) {
                $errors[] = $error;
            }
        }
        return new DocumentValidationResult($errors);
    }
}
