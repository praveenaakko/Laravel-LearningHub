<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotReservedUsername implements ValidationRule
{
    /**
     * @var list<string>
     */
    private array $reserved = [
        'admin',
        'root',
        'system',
        'support',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (in_array(strtolower((string) $value), $this->reserved, true)) {
            $fail('The :attribute is reserved and cannot be used.');
        }
    }
}
