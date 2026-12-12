<?php

declare(strict_types=1);

use App\Demo\DemoRunner;
use App\Validation\Rule\RequireMetaRule;

require __DIR__ . '/../vendor/autoload.php';

// Check required metadata fields
$rules = new RequireMetaRule(['title', 'fileName', 'mimeType']);
$fileFolder = 'example-files';
try {
    $demo = new DemoRunner(dirname(__DIR__) . "/{$fileFolder}", $rules);
    $demo->run();
} catch (RuntimeException $e) {
    fwrite(STDERR, "Error: {$e->getMessage()}\n");
    exit(1);
}
