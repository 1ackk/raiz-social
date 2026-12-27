<?php

namespace App\Models;

use App\Support\Texto;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Especie del Catálogo español de especies exóticas invasoras (RD 630/2013).
 *
 * @property int $id
 * @property string $scientific_name
 * @property list<string> $synonyms
 * @property list<string> $common_names
 * @property list<string> $exceptions
 */
#[Fillable(['scientific_name', 'synonyms', 'common_names', 'exceptions'])]
class InvasiveSpecies extends Model
{
    public const string MESSAGE = 'Esta especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013) y no se puede intercambiar.';

    protected $table = 'invasive_species';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'synonyms' => 'array',
            'common_names' => 'array',
            'exceptions' => 'array',
        ];
    }

    /**
     * Indica si el texto escrito por el usuario nombra una especie del catálogo.
     */
    public static function includes(string $species): bool
    {
        return self::all()->contains(fn (self $invasive) => $invasive->matches($species));
    }

    /**
     * El nombre científico basta con que aparezca: «Ailanthus altissima joven».
     *
     * El común tiene que ser todo el texto, o todo lo que hay entre comas,
     * barras o paréntesis. Muchos son ambiguos: «mimosa» es la Acacia dealbata
     * del catálogo, pero la Mimosa pudica se puede intercambiar.
     */
    private function matches(string $species): bool
    {
        $text = self::withBorders($species);
        $appears = fn (string $name) => str_contains($text, self::withBorders($name));

        if (array_any($this->exceptions, $appears)) {
            return false;
        }

        if (array_any([$this->scientific_name, ...$this->synonyms], $appears)) {
            return true;
        }

        $parts = array_map(self::withBorders(...), preg_split('/[,;\/()]+/', $species) ?: []);

        return array_any(
            $this->common_names,
            fn (string $name) => in_array(self::withBorders($name), $parts, true),
        );
    }

    /**
     * Normaliza y deja un espacio a cada lado, para comparar palabras enteras.
     */
    private static function withBorders(string $text): string
    {
        return ' '.Texto::normalizar($text).' ';
    }
}
