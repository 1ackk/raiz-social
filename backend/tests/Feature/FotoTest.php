<?php

use App\Support\Foto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    Storage::fake('public');
});

/**
 * JPEG de 40x20 con la mitad izquierda roja y la derecha azul, y con metadatos
 * como los de un móvil: orientación, modelo y coordenadas GPS.
 */
function fotoDeMovil(int $orientacion): UploadedFile
{
    $imagen = imagecreatetruecolor(40, 20);
    imagefilledrectangle($imagen, 0, 0, 19, 19, 0xFF0000);
    imagefilledrectangle($imagen, 20, 0, 39, 19, 0x0000FF);
    ob_start();
    imagejpeg($imagen, null, 100);
    $jpeg = ob_get_clean();

    // Etiqueta EXIF: número, tipo, cuántos valores y el valor (o dónde está)
    $corto = fn (int $etiqueta, int $valor) => pack('vvVvv', $etiqueta, 3, 1, $valor, 0);
    $largo = fn (int $etiqueta, int $tipo, int $cuantos, int $valor) => pack('vvVV', $etiqueta, $tipo, $cuantos, $valor);
    $latitud = pack('V6', 37, 1, 59, 1, 12, 1);

    $exif = 'II*'."\0".pack('V', 8)
        .pack('v', 3).$largo(0x0110, 2, 12, 50).$corto(0x0112, $orientacion).$largo(0x8825, 4, 1, 62).pack('V', 0)
        ."MovilDePepa\0"
        .pack('v', 2).pack('vvV', 1, 2, 2)."N\0\0\0".$largo(2, 5, 3, 92).pack('V', 0)
        .$latitud;
    $segmento = "Exif\0\0".$exif;

    $contenido = substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($segmento) + 2).$segmento.substr($jpeg, 2);

    return UploadedFile::fake()->createWithContent('foto.jpg', $contenido);
}

function colorEn(string $contenido, int $x, int $y): string
{
    $imagen = imagecreatefromstring($contenido);

    return (imagecolorat($imagen, $x, $y) & 0xFF) > 128 ? 'azul' : 'rojo';
}

test('quita la ubicación y los demás metadatos', function () {
    $foto = fotoDeMovil(1);
    $original = exif_read_data($foto->getPathname());

    // La foto de prueba los lleva de verdad
    expect($original['Model'])->toBe('MovilDePepa')
        ->and($original['GPSLatitude'])->toBe(['37/1', '59/1', '12/1']);

    $ruta = Foto::guardar($foto, 'listings', 'fotos.0');
    $guardada = Storage::disk('public')->get($ruta);

    expect($ruta)->toStartWith('listings/')->toEndWith('.webp')
        ->and(getimagesizefromstring($guardada)['mime'])->toBe('image/webp')
        ->and($guardada)->not->toContain('MovilDePepa')
        ->and($guardada)->not->toContain(pack('V6', 37, 1, 59, 1, 12, 1))
        ->and(strtolower($guardada))->not->toContain('exif');
});

test('endereza la foto según su orientación', function (int $orientacion, int $ancho, array $rojo, array $azul) {
    $guardada = Storage::disk('public')->get(Foto::guardar(fotoDeMovil($orientacion), 'listings', 'fotos.0'));

    expect(getimagesizefromstring($guardada)[0])->toBe($ancho)
        ->and(colorEn($guardada, ...$rojo))->toBe('rojo')
        ->and(colorEn($guardada, ...$azul))->toBe('azul');
})->with([
    'normal' => [1, 40, [5, 10], [35, 10]],
    'boca abajo' => [3, 40, [35, 10], [5, 10]],
    'girada a la derecha' => [6, 20, [10, 5], [10, 35]],
    'girada a la izquierda' => [8, 20, [10, 35], [10, 5]],
    'en espejo' => [2, 40, [35, 10], [5, 10]],
]);

test('reduce las fotos grandes sin deformarlas y respeta las pequeñas', function (int $ancho, int $alto, array $esperado) {
    $ruta = Foto::guardar(UploadedFile::fake()->image('foto.png', $ancho, $alto), 'listings', 'fotos.0');

    expect(array_slice(getimagesizefromstring(Storage::disk('public')->get($ruta)), 0, 2))->toBe($esperado);
})->with([
    'grande' => [3000, 1500, [2000, 1000]],
    'pequeña' => [300, 200, [300, 200]],
]);

test('conserva la transparencia', function () {
    $imagen = imagecreatetruecolor(2400, 10);
    imagealphablending($imagen, false);
    imagesavealpha($imagen, true);
    imagefill($imagen, 0, 0, imagecolorallocatealpha($imagen, 0, 0, 0, 127));
    ob_start();
    imagepng($imagen);

    $ruta = Foto::guardar(UploadedFile::fake()->createWithContent('foto.png', ob_get_clean()), 'listings', 'fotos.0');
    $guardada = imagecreatefromstring(Storage::disk('public')->get($ruta));

    expect(imagecolorat($guardada, 100, 4) >> 24)->toBe(127);
});

test('rechaza las fotos que no se pueden leer o con demasiada resolución', function (Closure $contenido, string $mensaje) {
    $foto = UploadedFile::fake()->createWithContent('foto.png', $contenido());

    expect(fn () => Foto::guardar($foto, 'listings', 'fotos.2'))
        ->toThrow(fn (ValidationException $e) => expect($e->errors())->toBe(['fotos.2' => [$mensaje]]));

    expect(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'no es una foto' => [fn () => 'hola', 'No se ha podido leer la foto. Prueba con otra.'],
    // Cabecera de un PNG de 60000x60000, sin nada más
    'demasiada resolución' => [
        fn () => "\x89PNG\r\n\x1a\n".pack('N', 13).'IHDR'.pack('NN', 60000, 60000)."\x08\x02\0\0\0".pack('N', 0),
        'La foto tiene demasiada resolución. El máximo son 50 megapíxeles.',
    ],
]);
