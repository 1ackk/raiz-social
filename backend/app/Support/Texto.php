<?php

namespace App\Support;

use Illuminate\Support\Str;

class Texto
{
    /**
     * Quita tildes, mayúsculas y signos: «L'Alcúdia» pasa a ser «l alcudia».
     */
    public static function normalizar(string $texto): string
    {
        return Str::of($texto)->ascii()->lower()->replaceMatches('/[^a-z0-9]+/', ' ')->trim()->toString();
    }
}
