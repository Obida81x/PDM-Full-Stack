<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Accepts only addresses that are safe to put in an <img src> or <a href>:
 * empty, a site-relative path (/uploads/…), or an absolute http(s) URL.
 * Everything else (javascript:, data:, //host, …) is rejected, which blocks script-injection links.
 * With `$artName` a built-in illustration name (e.g. "laptop") is accepted too.
 */
class SafeUrl implements ValidationRule
{
    public function __construct(private bool $artName = false)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }
        if (!is_string($value) || strlen($value) > 500) {
            $fail('الرابط غير صالح.');
            return;
        }

        $relative = preg_match('#^/(?!/)[A-Za-z0-9_\-./%]+$#', $value) && !str_contains($value, '..');
        $absolute = preg_match('#^https?://#i', $value) && filter_var($value, FILTER_VALIDATE_URL);
        $art = $this->artName && preg_match('/^[a-z]{2,12}$/', $value);

        if (!$relative && !$absolute && !$art) {
            $fail('الرابط غير صالح (يجب أن يبدأ بـ https:// أو يكون مساراً داخل الموقع).');
        }
    }
}
