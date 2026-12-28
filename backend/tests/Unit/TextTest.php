<?php

use App\Support\Text;

test('normaliza el texto para comparar y buscar', function (string $text, string $expected) {
    expect(Text::normalize($text))->toBe($expected);
})->with([
    'tildes y mayúsculas' => ['ÁGUILAS', 'aguilas'],
    'eñe' => ['Peñíscola', 'peniscola'],
    'apóstrofos' => ["L'Alcúdia", 'l alcudia'],
    'espacios de más' => ["  San   Javier\n", 'san javier'],
    'comodines de LIKE' => ['100%_mur', '100 mur'],
    'solo signos' => ['¿?%_', ''],
]);
