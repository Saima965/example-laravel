<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class SafeUrl implements Rule
{
    public function passes($attribute, $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (! is_string($value)) {
            return false;
        }

        if (str_starts_with($value, '/')) {
            $pattern = '/^(?:\/|[A-Za-z0-9._~!$&\'()*+,;=:@%\/-]+)(?:\?[A-Za-z0-9._~!$&\'()*+,;=:@%\/?[\]-]*)?(?:#[A-Za-z0-9._~!$&\'()*+,;=:@%\/?[\]-]*)?$/';

            return preg_match($pattern, $value) === 1;
        }

        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    public function message(): string
    {
        return 'The destination must be a valid internal path or external URL.';
    }
}
