<?php

use App\Support\Photo;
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
function phonePhoto(int $orientation): UploadedFile
{
    $image = imagecreatetruecolor(40, 20);
    imagefilledrectangle($image, 0, 0, 19, 19, 0xFF0000);
    imagefilledrectangle($image, 20, 0, 39, 19, 0x0000FF);
    ob_start();
    imagejpeg($image, null, 100);
    $jpeg = ob_get_clean();

    // Etiqueta EXIF: número, tipo, cuántos valores y el valor (o dónde está)
    $short = fn (int $tag, int $value) => pack('vvVvv', $tag, 3, 1, $value, 0);
    $long = fn (int $tag, int $type, int $count, int $value) => pack('vvVV', $tag, $type, $count, $value);
    $latitude = pack('V6', 37, 1, 59, 1, 12, 1);

    $exif = 'II*'."\0".pack('V', 8)
        .pack('v', 3).$long(0x0110, 2, 12, 50).$short(0x0112, $orientation).$long(0x8825, 4, 1, 62).pack('V', 0)
        ."MovilDePepa\0"
        .pack('v', 2).pack('vvV', 1, 2, 2)."N\0\0\0".$long(2, 5, 3, 92).pack('V', 0)
        .$latitude;
    $segment = "Exif\0\0".$exif;

    $contents = substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($segment) + 2).$segment.substr($jpeg, 2);

    return UploadedFile::fake()->createWithContent('foto.jpg', $contents);
}

function colorAt(string $contents, int $x, int $y): string
{
    $image = imagecreatefromstring($contents);

    return (imagecolorat($image, $x, $y) & 0xFF) > 128 ? 'blue' : 'red';
}

test('quita la ubicación y los demás metadatos', function () {
    $photo = phonePhoto(1);
    $original = exif_read_data($photo->getPathname());

    // La foto de prueba los lleva de verdad
    expect($original['Model'])->toBe('MovilDePepa')
        ->and($original['GPSLatitude'])->toBe(['37/1', '59/1', '12/1']);

    $path = Photo::store($photo, 'listings', 'photos.0');
    $stored = Storage::disk('public')->get($path);

    expect($path)->toStartWith('listings/')->toEndWith('.webp')
        ->and(getimagesizefromstring($stored)['mime'])->toBe('image/webp')
        ->and($stored)->not->toContain('MovilDePepa')
        ->and($stored)->not->toContain(pack('V6', 37, 1, 59, 1, 12, 1))
        ->and(strtolower($stored))->not->toContain('exif');
});

test('endereza la foto según su orientación', function (int $orientation, int $width, array $red, array $blue) {
    $stored = Storage::disk('public')->get(Photo::store(phonePhoto($orientation), 'listings', 'photos.0'));

    expect(getimagesizefromstring($stored)[0])->toBe($width)
        ->and(colorAt($stored, ...$red))->toBe('red')
        ->and(colorAt($stored, ...$blue))->toBe('blue');
})->with([
    'normal' => [1, 40, [5, 10], [35, 10]],
    'boca abajo' => [3, 40, [35, 10], [5, 10]],
    'girada a la derecha' => [6, 20, [10, 5], [10, 35]],
    'girada a la izquierda' => [8, 20, [10, 35], [10, 5]],
    'en espejo' => [2, 40, [35, 10], [5, 10]],
]);

test('reduce las fotos grandes sin deformarlas y respeta las pequeñas', function (int $width, int $height, array $expected) {
    $path = Photo::store(UploadedFile::fake()->image('foto.png', $width, $height), 'listings', 'photos.0');

    expect(array_slice(getimagesizefromstring(Storage::disk('public')->get($path)), 0, 2))->toBe($expected);
})->with([
    'grande' => [3000, 1500, [2000, 1000]],
    'pequeña' => [300, 200, [300, 200]],
]);

test('conserva la transparencia', function () {
    $image = imagecreatetruecolor(2400, 10);
    imagealphablending($image, false);
    imagesavealpha($image, true);
    imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
    ob_start();
    imagepng($image);

    $path = Photo::store(UploadedFile::fake()->createWithContent('foto.png', ob_get_clean()), 'listings', 'photos.0');
    $stored = imagecreatefromstring(Storage::disk('public')->get($path));

    expect(imagecolorat($stored, 100, 4) >> 24)->toBe(127);
});

test('rechaza las fotos que no se pueden leer o con demasiada resolución', function (Closure $contents, string $message) {
    $photo = UploadedFile::fake()->createWithContent('foto.png', $contents());

    expect(fn () => Photo::store($photo, 'listings', 'photos.2'))
        ->toThrow(fn (ValidationException $e) => expect($e->errors())->toBe(['photos.2' => [$message]]));

    expect(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'no es una foto' => [fn () => 'hola', 'No se ha podido leer la foto. Prueba con otra.'],
    // Cabecera de un PNG de 60000x60000, sin nada más
    'demasiada resolución' => [
        fn () => "\x89PNG\r\n\x1a\n".pack('N', 13).'IHDR'.pack('NN', 60000, 60000)."\x08\x02\0\0\0".pack('N', 0),
        'La foto tiene demasiada resolución. El máximo son 50 megapíxeles.',
    ],
]);
