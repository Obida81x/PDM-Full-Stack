<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Guards free-form content (texts, story, project fields): the value must be an array / object
 * whose leaves are plain strings, numbers, booleans or null, with sane limits on depth, size and length.
 * This keeps the stored documents small and free of unexpected structures.
 */
class SafeTree implements ValidationRule
{
    private const MAX_DEPTH = 7;
    private const MAX_NODES = 1500;
    private const MAX_STRING = 5000;

    private int $nodes = 0;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $this->nodes = 0;
        if (!is_array($value) || !$this->walk($value, 1)) {
            $fail('المحتوى المُرسل غير صالح أو كبير جداً.');
        }
    }

    /** Walks the tree and returns false as soon as a limit is broken. */
    private function walk(array $node, int $depth): bool
    {
        if ($depth > self::MAX_DEPTH) {
            return false;
        }
        foreach ($node as $value) {
            if (++$this->nodes > self::MAX_NODES) {
                return false;
            }
            if (is_array($value)) {
                if (!$this->walk($value, $depth + 1)) {
                    return false;
                }
            } elseif (is_string($value)) {
                if (mb_strlen($value) > self::MAX_STRING) {
                    return false;
                }
            } elseif (!is_scalar($value) && $value !== null) {
                return false;
            }
        }

        return true;
    }
}
