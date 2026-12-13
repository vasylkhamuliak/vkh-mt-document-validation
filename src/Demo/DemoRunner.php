<?php

declare(strict_types=1);

namespace App\Demo;

use App\Document\Document;
use App\Validation\DocumentValidation;
use App\Validation\DocumentValidationResult;
use JsonException;
use RuntimeException;

final class DemoRunner
{
    public function __construct(
        private readonly string $dir,
        private readonly DocumentValidation $validator
    ) {}


    public function run(): void
    {
        $exampleFiles = $this->findExampleFiles();
        foreach ($exampleFiles as $file) {
            $document = $this->createDocument($this->readJsonFile($file));
            $result = $this->validator->validate($document);
            $this->showResult($document, $result);
        }
    }

    private function showResult(Document $document, DocumentValidationResult $result): void
    {
        $docIds = "{$document->id} (tenant id: {$document->tenantId})";
        if ($result->isValid()) {
            echo "✓ Document {$docIds} is valid.\n";
        } else {
            echo "✗ Document {$docIds} is invalid!\n";
            echo "Validation errors:\n";
            foreach ($result->errors as $error) {
                echo "- {$error}\n";
            }
        }
    }

    /**
     * @param array<mixed> $data
     */
    public function createDocument(array $data): Document
    {
        /** @var array{id: string, tenantId: string, content: string, metadata: array<string, mixed>} $data */
        return new Document($data['id'], $data['tenantId'], $data['content'], $data['metadata']);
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
