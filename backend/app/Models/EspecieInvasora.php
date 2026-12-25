<?php

namespace App\Models;

use App\Support\Texto;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Especie del Catálogo español de especies exóticas invasoras (RD 630/2013).
 *
 * @property int $id
 * @property string $nombre_cientifico
 * @property list<string> $sinonimos
 * @property list<string> $nombres_comunes
 * @property list<string> $excepciones
 */
#[Fillable(['nombre_cientifico', 'sinonimos', 'nombres_comunes', 'excepciones'])]
class EspecieInvasora extends Model
{
    public const string MENSAJE = 'Esta especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013) y no se puede intercambiar.';

    protected $table = 'especies_invasoras';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sinonimos' => 'array',
            'nombres_comunes' => 'array',
            'excepciones' => 'array',
        ];
    }

    /**
     * Indica si el texto escrito por el usuario nombra una especie del catálogo.
     */
    public static function incluye(string $especie): bool
    {
        return self::all()->contains(fn (self $invasora) => $invasora->coincideCon($especie));
    }

    /**
     * El nombre científico basta con que aparezca: «Ailanthus altissima joven».
     *
     * El común tiene que ser todo el texto, o todo lo que hay entre comas,
     * barras o paréntesis. Muchos son ambiguos: «mimosa» es la Acacia dealbata
     * del catálogo, pero la Mimosa pudica se puede intercambiar.
     */
    private function coincideCon(string $especie): bool
    {
        $texto = self::conBordes($especie);
        $aparece = fn (string $nombre) => str_contains($texto, self::conBordes($nombre));

        if (array_any($this->excepciones, $aparece)) {
            return false;
        }

        if (array_any([$this->nombre_cientifico, ...$this->sinonimos], $aparece)) {
            return true;
        }

        $partes = array_map(self::conBordes(...), preg_split('/[,;\/()]+/', $especie) ?: []);

        return array_any(
            $this->nombres_comunes,
            fn (string $nombre) => in_array(self::conBordes($nombre), $partes, true),
        );
    }

    /**
     * Normaliza y deja un espacio a cada lado, para comparar palabras enteras.
     */
    private static function conBordes(string $texto): string
    {
        return ' '.Texto::normalizar($texto).' ';
    }
}
