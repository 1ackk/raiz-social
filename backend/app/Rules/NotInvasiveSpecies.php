<?php

namespace App\Rules;

use App\Models\InvasiveSpecies;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotInvasiveSpecies implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (InvasiveSpecies::includes($value)) {
            $fail(InvasiveSpecies::MESSAGE);
        }
    }
}
