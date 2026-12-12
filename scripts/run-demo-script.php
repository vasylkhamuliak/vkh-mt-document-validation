<?php

declare(strict_types=1);

use App\Demo\DemoRunner;

require __DIR__ . '/../vendor/autoload.php';

$fileFolder = 'example-files';
try {
    $demo = new DemoRunner(dirname(__DIR__) . "/{$fileFolder}");
    $demo->run();
} catch (RuntimeException $e) {
    fwrite(STDERR, "Error: {$e->getMessage()}\n");
    exit(1);
}
