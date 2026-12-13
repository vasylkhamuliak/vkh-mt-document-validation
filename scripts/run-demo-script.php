<?php

declare(strict_types=1);

use App\Demo\DemoRunner;
use App\Tenant\InMemoryTenantRuleProvider;
use App\Validation\DocumentValidation;
use App\Validation\Rule\RequireMetaRule;

require __DIR__ . '/../vendor/autoload.php';

// Rules
$requireFileInfo = new RequireMetaRule(['title', 'fileName', 'mimeType']);
$requireFileName = new RequireMetaRule(['fileName']);
$requireAuthorship = new RequireMetaRule(['author', 'createdAt']);

// Rules for each tenant
$ruleProvider = new InMemoryTenantRuleProvider(
    rulesByTenant: [
        'tenant-1' => [$requireFileInfo],
        'tenant-2' => [$requireAuthorship],
    ],
    defaultRules: [$requireFileName],
);

$validator = new DocumentValidation($ruleProvider);

$exampleDir = dirname(__DIR__) . '/example-files';
try {
    (new DemoRunner($exampleDir, $validator))->run();
} catch (RuntimeException $e) {
    fwrite(STDERR, "Error: {$e->getMessage()}\n");
    exit(1);
}
