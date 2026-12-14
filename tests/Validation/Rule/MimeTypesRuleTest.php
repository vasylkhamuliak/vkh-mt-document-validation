<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use App\Document\Document;
use App\Validation\Rule\MimeTypesRule;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MimeTypesRule::class)]
#[UsesClass(Document::class)]
final class MimeTypesRuleTest extends TestCase
{
    public function testIsValidWhenMimeTypeIsAllowedInAnyCase(): void
    {
        $noErrors = [];
        $rule = new MimeTypesRule(['application/pdf']);
        $document = new Document(
            '1',
            'tenant-1',
            'Some content',
            ['mimeType' => 'APPLICATION/PDF'],
        );

        self::assertSame($noErrors, $rule->validate($document));
    }

    public function testReturnsErrorWhenMimeTypeIsNotAllowed(): void
    {
        $errors = [
            'MIME type `image/png` is not allowed.',
        ];
        $rule = new MimeTypesRule(['application/pdf']);
        $document = new Document(
            '1',
            'tenant-1',
            'Some content',
            ['mimeType' => 'image/png'],
        );

        self::assertSame($errors, $rule->validate($document));
    }

    public function testIsValidWhenMimeTypeIsMissing(): void
    {
        $noErrors = [];
        $rule = new MimeTypesRule(['application/pdf']);
        $document = new Document(
            '1',
            'tenant-1',
            'Some content',
            [],
        );

        self::assertSame($noErrors, $rule->validate($document));
    }

    public function testReturnsErrorWhenMimeTypeIsNotString(): void
    {
        $errors = [
            'Field `mimeType` must be a string.',
        ];
        $rule = new MimeTypesRule(['application/pdf']);
        $document = new Document(
            '1',
            'tenant-1',
            'Some content',
            ['mimeType' => 123],
        );

        self::assertSame($errors, $rule->validate($document));
    }

    public function testReturnsErrorWhenMimeTypeIsEmpty(): void
    {
        $errors = [
            'Field `mimeType` must not be empty.',
        ];
        $rule = new MimeTypesRule(['application/pdf']);
        $document = new Document(
            '1',
            'tenant-1',
            'Some content',
            ['mimeType' => '  '],
        );

        self::assertSame($errors, $rule->validate($document));
    }

    public function testThrowsExceptionWhenAllowedTypesAreEmpty(): void
    {
        $allowedTypes = [];

        $this->expectException(InvalidArgumentException::class);
        new MimeTypesRule($allowedTypes);
    }
}
