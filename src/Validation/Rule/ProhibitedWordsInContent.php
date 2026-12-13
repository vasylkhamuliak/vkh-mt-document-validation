<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Document\Document;
use InvalidArgumentException;

final class ProhibitedWordsInContent implements ValidationRuleInterface
{
    /**
     * @param list<string> $prohibitedWords
     */
    public function __construct(
        private readonly array $prohibitedWords,
    ) {
        if ($prohibitedWords === []) {
            throw new InvalidArgumentException("Please add prohibited words");
        }

        foreach ($prohibitedWords as $word) {
            if (empty($word)) {
                throw new InvalidArgumentException('Prohibited word must not be empty.');
            }
        }
    }

    /**
     * @return array|string[]
     */
    public function validate(Document $document): array
    {
        $errors = [];
        foreach ($this->prohibitedWords as $word) {
            if ($this->containsWord($document->content, $word)) {
                $errors[] = "Prohibited word - {$word}";
            }
        }
        return $errors;
    }

    private function containsWord(string $content, string $word): bool
    {
        $pattern = '/(?<![\p{L}\p{N}_])' . preg_quote(trim($word), '/') . '(?![\p{L}\p{N}_])/iu';

        return preg_match($pattern, $content) === 1;
    }
}
