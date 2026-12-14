<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use App\Document\Document;
use App\Validation\Rule\MimeTypesRule;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MimeTypesRule::class)]
#[UsesClass(Document::class)]
class MimeTypesRuleTest extends TestCase
{
    public function testPassesForAllowedTypeInAnyCase(): void
    {
        $rule = new MimeTypesRule(['application/pdf']);

        self::assertSame([], $rule->validate(new Document('1', 'tenant-1', '', ['mimeType' => 'APPLICATION/PDF'])));
    }

    public function testFailsForNotAllowedType(): void
    {
        $rule = new MimeTypesRule(['application/pdf']);

        $errors = $rule->validate(new Document('1', 'tenant-1', '', ['mimeType' => 'image/png']));

        self::assertSame(['MIME type `image/png` is not allowed.'], $errors);
    }

    public function testSkipsDocumentWithoutMimeType(): void
    {
        $rule = new MimeTypesRule(['application/pdf']);

        self::assertSame([], $rule->validate(new Document('1', 'tenant-1', '', [])));
    }
}
