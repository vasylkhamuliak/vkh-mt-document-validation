<?php

declare(strict_types=1);

namespace App\Demo;

use JsonException;
use RuntimeException;

final class DemoRunner
{
    public function __construct(private readonly string $dir) {}

    public function run(): void
    {
        $exampleFiles = $this->findExampleFiles();
        foreach ($exampleFiles as $file) {
            var_dump($this->readJsonFile($file));
        }
    }

    /**
     * @return array<mixed>
     */
    private function readJsonFile(string $file): array
    {
        $json = (string) file_get_contents($file);
        try {
            $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new RuntimeException("Invalid JSON in {$file}: {$e->getMessage()}", previous: $e);
        }

        return is_array($data) ? $data : [];
    }

    /**
     * @return list<string>
     */
    private function findExampleFiles(): array
    {
        $files = glob("{$this->dir}/*.json");
        return $files ?: [];
    }
}
