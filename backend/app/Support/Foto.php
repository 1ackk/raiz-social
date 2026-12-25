<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class Foto
{
    private const int LADO_MAXIMO = 2000;

    // Las cámaras de 50 megapíxeles entran. Una foto ocupa en memoria 4 bytes por píxel
    private const int PIXELES_MAXIMOS = 50_000_000;

    private const string MEMORIA = '512M';

    private const int CALIDAD = 82;

    /**
     * Guarda en el disco «public» una copia WebP de la foto y devuelve su ruta.
     *
     * La copia se dibuja de nuevo y solo lleva los píxeles: ni la ubicación GPS,
     * ni la fecha, ni el modelo de móvil, ni nada escondido en el fichero.
     *
     * @param  string  $campo  campo del formulario al que se asocia el error
     */
    public static function guardar(UploadedFile $foto, string $carpeta, string $campo): string
    {
        $imagen = self::reducir(self::abrir($foto->getPathname(), $campo));
        $imagen = self::enderezar($imagen, self::orientacion($foto->getPathname()));

        $ruta = $carpeta.'/'.Str::random(40).'.webp';

        if (! Storage::disk('public')->put($ruta, self::aWebp($imagen))) {
            throw new RuntimeException("No se ha podido guardar la foto {$ruta}.");
        }

        return $ruta;
    }

    private static function abrir(string $fichero, string $campo): GdImage
    {
        [$ancho, $alto] = @getimagesize($fichero) ?: [0, 0];

        if ($ancho * $alto > self::PIXELES_MAXIMOS) {
            throw ValidationException::withMessages([$campo => 'La foto tiene demasiada resolución. El máximo son 50 megapíxeles.']);
        }

        self::ampliarMemoria();

        $imagen = $ancho > 0 ? @imagecreatefromstring((string) file_get_contents($fichero)) : false;

        if ($imagen === false) {
            throw ValidationException::withMessages([$campo => 'No se ha podido leer la foto. Prueba con otra.']);
        }

        // WebP no admite las paletas de colores de algunos PNG
        imagepalettetotruecolor($imagen);

        return $imagen;
    }

    private static function reducir(GdImage $imagen): GdImage
    {
        $escala = self::LADO_MAXIMO / max(imagesx($imagen), imagesy($imagen));

        if ($escala >= 1) {
            return $imagen;
        }

        return self::comprobar(imagescale(
            $imagen,
            max(1, (int) round(imagesx($imagen) * $escala)),
            max(1, (int) round(imagesy($imagen) * $escala)),
        ));
    }

    /**
     * Los móviles guardan la foto tumbada y apuntan en los metadatos cómo girarla.
     * Como los metadatos se pierden, hay que girarla de verdad.
     */
    private static function enderezar(GdImage $imagen, int $orientacion): GdImage
    {
        $grados = match ($orientacion) {
            3 => 180,
            5, 6 => 270,
            7, 8 => 90,
            default => 0,
        };

        if ($grados !== 0) {
            $imagen = self::comprobar(imagerotate($imagen, $grados, 0));
        }

        // Las demás son fotos en espejo
        match ($orientacion) {
            2, 5, 7 => imageflip($imagen, IMG_FLIP_HORIZONTAL),
            4 => imageflip($imagen, IMG_FLIP_VERTICAL),
            default => null,
        };

        return $imagen;
    }

    private static function orientacion(string $fichero): int
    {
        // Solo la usan los JPEG
        if (mime_content_type($fichero) !== 'image/jpeg') {
            return 1;
        }

        $datos = @exif_read_data($fichero);

        return (int) ($datos['Orientation'] ?? 1);
    }

    private static function aWebp(GdImage $imagen): string
    {
        imagesavealpha($imagen, true);

        ob_start();
        $correcto = imagewebp($imagen, null, self::CALIDAD);
        $contenido = (string) ob_get_clean();

        if (! $correcto || $contenido === '') {
            throw new RuntimeException('No se ha podido convertir una foto a WebP.');
        }

        return $contenido;
    }

    private static function comprobar(GdImage|false $imagen): GdImage
    {
        return $imagen ?: throw new RuntimeException('No se ha podido procesar una foto.');
    }

    /**
     * El límite habitual de PHP (128 MB) no llega para las fotos más grandes.
     */
    private static function ampliarMemoria(): void
    {
        $limite = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($limite > 0 && $limite < ini_parse_quantity(self::MEMORIA)) {
            ini_set('memory_limit', self::MEMORIA);
        }
    }
}
