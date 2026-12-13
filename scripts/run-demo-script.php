<?php

declare(strict_types=1);

use App\Demo\DemoRunner;
use App\Tenant\InMemoryTenantRuleProvider;
use App\Validation\DocumentValidation;
use App\Validation\Rule\DocumentMaxSizeRule;
use App\Validation\Rule\MimeTypesRule;
use App\Validation\Rule\ProhibitedWordsInContent;
use App\Validation\Rule\RequireMetaRule;

require __DIR__ . '/../vendor/autoload.php';

// Rules
$requireFileInfo = new RequireMetaRule(['title', 'fileName', 'mimeType']);
$requireFileName = new RequireMetaRule(['fileName']);
$requireAuthorship = new RequireMetaRule(['author', 'createdAt']);
$maxSize2Kb = new DocumentMaxSizeRule(maxSizeInBytes: 2 * 1024); // 2KB
$onlyPdfMimeType = new MimeTypesRule(['application/pdf']);
$prohibitedWords = new ProhibitedWordsInContent(['badwords', 'secret', 'confidential']);

// Rules for each tenant
$rulesByTenant = [
    'tenant-1' => [$requireFileInfo, $maxSize2Kb, $onlyPdfMimeType],
    'tenant-2' => [$requireAuthorship, $prohibitedWords],
];
$defaultRules = [$requireFileName, $maxSize2Kb];

$ruleProvider = new InMemoryTenantRuleProvider($rulesByTenant, $defaultRules);
$validator = new DocumentValidation($ruleProvider);

$exampleDir = dirname(__DIR__) . '/example-files';
try {
    (new DemoRunner($exampleDir, $validator))->run();
} catch (RuntimeException $e) {
    fwrite(STDERR, "Error: {$e->getMessage()}\n");
    exit(1);
}
