<?php

declare(strict_types=1);

namespace Tests\Validation;

use App\Validation\DocumentValidationResult;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DocumentValidationResult::class)]
final class DocumentValidationResultTest extends TestCase
{
    public function testIsValidWhenThereAreNoErrors(): void
    {
        $noErrors = [];
        $result = new DocumentValidationResult($noErrors);

        self::assertTrue($result->isValid());
        self::assertSame($noErrors, $result->errors);
    }
}
