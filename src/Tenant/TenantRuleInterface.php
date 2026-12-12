<?php

declare(strict_types=1);

namespace App\Tenant;

use App\Validation\Rule\ValidationRuleInterface;

interface TenantRuleInterface
{
    /**
     * @return list<ValidationRuleInterface>
    */
    public function rulesFor(string $tenantId): array;
}
