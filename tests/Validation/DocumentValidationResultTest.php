<?php

namespace Tests\Validation;

use App\Validation\DocumentValidationResult;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DocumentValidationResult::class)]
class DocumentValidationResultTest extends TestCase
{
    public function testIsValidWhenThereAreNoErrors(): void
    {
        $result = new DocumentValidationResult([]);

        self::assertTrue($result->isValid());
        self::assertSame([], $result->errors);
    }
}
