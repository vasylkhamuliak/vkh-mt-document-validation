<?php

declare(strict_types=1);

namespace App\Tenant;

use App\Validation\Rule\ValidationRuleInterface;

final class InMemoryTenantRuleProvider implements TenantRuleInterface
{
    /**
     * @param array<string, list<ValidationRuleInterface>> $rulesByTenant
     * @param list<ValidationRuleInterface> $defaultRules
     */
    public function __construct(
        private readonly array $rulesByTenant,
        private readonly array $defaultRules,
    ) {}

    public function rulesFor(string $tenantId): array
    {
        return $this->rulesByTenant[$tenantId] ?? $this->defaultRules;
    }
}
