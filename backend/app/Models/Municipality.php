<?php

namespace App\Models;

use App\Support\Texto;
use Database\Factories\MunicipalityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $search_name
 * @property string $province
 */
#[Fillable(['name', 'province'])]
class Municipality extends Model
{
    /** @use HasFactory<MunicipalityFactory> */
    use HasFactory;

    /**
     * Quita tildes, mayúsculas y signos: «L'Alcúdia» pasa a ser «l alcudia».
     */
    public static function normalize(string $text): string
    {
        return Texto::normalizar($text);
    }

    /**
     * Al guardar el nombre se guarda también su versión para buscar.
     *
     * @return Attribute<string, string>
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => [
                'name' => $value,
                'search_name' => self::normalize($value),
            ],
        );
    }
}
