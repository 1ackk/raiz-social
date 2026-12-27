<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class Photo
{
    private const int MAX_SIDE = 2000;

    // Las cámaras de 50 megapíxeles entran. Una foto ocupa en memoria 4 bytes por píxel
    private const int MAX_PIXELS = 50_000_000;

    private const string MEMORY = '512M';

    private const int QUALITY = 82;

    /**
     * Guarda en el disco «public» una copia WebP de la foto y devuelve su ruta.
     *
     * La copia se dibuja de nuevo y solo lleva los píxeles: ni la ubicación GPS,
     * ni la fecha, ni el modelo de móvil, ni nada escondido en el fichero.
     *
     * @param  string  $field  campo del formulario al que se asocia el error
     */
    public static function store(UploadedFile $photo, string $folder, string $field): string
    {
        $image = self::shrink(self::open($photo->getPathname(), $field));
        $image = self::straighten($image, self::orientation($photo->getPathname()));

        $path = $folder.'/'.Str::random(40).'.webp';

        if (! Storage::disk('public')->put($path, self::toWebp($image))) {
            throw new RuntimeException("No se ha podido guardar la foto {$path}.");
        }

        return $path;
    }

    private static function open(string $file, string $field): GdImage
    {
        [$width, $height] = @getimagesize($file) ?: [0, 0];

        if ($width * $height > self::MAX_PIXELS) {
            throw ValidationException::withMessages([$field => 'La foto tiene demasiada resolución. El máximo son 50 megapíxeles.']);
        }

        self::raiseMemoryLimit();

        $image = $width > 0 ? @imagecreatefromstring((string) file_get_contents($file)) : false;

        if ($image === false) {
            throw ValidationException::withMessages([$field => 'No se ha podido leer la foto. Prueba con otra.']);
        }

        // WebP no admite las paletas de colores de algunos PNG
        imagepalettetotruecolor($image);

        return $image;
    }

    private static function shrink(GdImage $image): GdImage
    {
        $scale = self::MAX_SIDE / max(imagesx($image), imagesy($image));

        if ($scale >= 1) {
            return $image;
        }

        return self::ensure(imagescale(
            $image,
            max(1, (int) round(imagesx($image) * $scale)),
            max(1, (int) round(imagesy($image) * $scale)),
        ));
    }

    /**
     * Los móviles guardan la foto tumbada y apuntan en los metadatos cómo girarla.
     * Como los metadatos se pierden, hay que girarla de verdad.
     */
    private static function straighten(GdImage $image, int $orientation): GdImage
    {
        $degrees = match ($orientation) {
            3 => 180,
            5, 6 => 270,
            7, 8 => 90,
            default => 0,
        };

        if ($degrees !== 0) {
            $image = self::ensure(imagerotate($image, $degrees, 0));
        }

        // Las demás son fotos en espejo
        match ($orientation) {
            2, 5, 7 => imageflip($image, IMG_FLIP_HORIZONTAL),
            4 => imageflip($image, IMG_FLIP_VERTICAL),
            default => null,
        };

        return $image;
    }

    private static function orientation(string $file): int
    {
        // Solo la usan los JPEG
        if (mime_content_type($file) !== 'image/jpeg') {
            return 1;
        }

        $data = @exif_read_data($file);

        return (int) ($data['Orientation'] ?? 1);
    }

    private static function toWebp(GdImage $image): string
    {
        imagesavealpha($image, true);

        ob_start();
        $converted = imagewebp($image, null, self::QUALITY);
        $contents = (string) ob_get_clean();

        if (! $converted || $contents === '') {
            throw new RuntimeException('No se ha podido convertir una foto a WebP.');
        }

        return $contents;
    }

    private static function ensure(GdImage|false $image): GdImage
    {
        return $image ?: throw new RuntimeException('No se ha podido procesar una foto.');
    }

    /**
     * El límite habitual de PHP (128 MB) no llega para las fotos más grandes.
     */
    private static function raiseMemoryLimit(): void
    {
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($limit > 0 && $limit < ini_parse_quantity(self::MEMORY)) {
            ini_set('memory_limit', self::MEMORY);
        }
    }
}
