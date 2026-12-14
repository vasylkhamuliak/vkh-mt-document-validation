<?php

declare(strict_types=1);

namespace Tests\Tenant;

use App\Tenant\InMemoryTenantRuleProvider;
use App\Validation\Rule\RequireMetaRule;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InMemoryTenantRuleProvider::class)]
#[UsesClass(RequireMetaRule::class)]
final class InMemoryTenantRuleProviderTest extends TestCase
{
    public function testReturnsRulesOfTenant(): void
    {
        $tenantRule = new RequireMetaRule(['title']);
        $defaultRules = [];
        $ruleProvider = new InMemoryTenantRuleProvider(
            [
                'tenant-1' => [$tenantRule],
            ],
            $defaultRules,
        );
        self::assertSame([$tenantRule], $ruleProvider->rulesFor('tenant-1'));
    }

    public function testDefaultRulesForUnknownTenant(): void
    {
        $tenantRule = [];
        $defaultRules = new RequireMetaRule(['fileName']);
        $ruleProvider = new InMemoryTenantRuleProvider(
            $tenantRule,
            [$defaultRules],
        );

        self::assertSame([$defaultRules], $ruleProvider->rulesFor('tenant-unknown'));
    }
}
