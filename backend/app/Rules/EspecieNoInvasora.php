<?php

namespace App\Rules;

use App\Models\EspecieInvasora;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EspecieNoInvasora implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (EspecieInvasora::incluye($value)) {
            $fail(EspecieInvasora::MENSAJE);
        }
    }
}
