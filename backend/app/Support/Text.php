<?php

namespace App\Support;

use Illuminate\Support\Str;

class Text
{
    /**
     * Quita tildes, mayúsculas y signos: «L'Alcúdia» pasa a ser «l alcudia».
     */
    public static function normalize(string $text): string
    {
        return Str::of($text)->ascii()->lower()->replaceMatches('/[^a-z0-9]+/', ' ')->trim()->toString();
    }
}
