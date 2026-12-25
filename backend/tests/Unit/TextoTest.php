<?php

use App\Support\Texto;

test('normaliza el texto para comparar y buscar', function (string $texto, string $esperado) {
    expect(Texto::normalizar($texto))->toBe($esperado);
})->with([
    'tildes y mayúsculas' => ['ÁGUILAS', 'aguilas'],
    'eñe' => ['Peñíscola', 'peniscola'],
    'apóstrofos' => ["L'Alcúdia", 'l alcudia'],
    'espacios de más' => ["  San   Javier\n", 'san javier'],
    'comodines de LIKE' => ['100%_mur', '100 mur'],
    'solo signos' => ['¿?%_', ''],
]);
