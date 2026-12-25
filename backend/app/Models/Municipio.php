<?php

namespace App\Models;

use App\Support\Texto;
use Database\Factories\MunicipioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nombre
 * @property string $nombre_busqueda
 * @property string $provincia
 */
#[Fillable(['nombre', 'provincia'])]
class Municipio extends Model
{
    /** @use HasFactory<MunicipioFactory> */
    use HasFactory;

    /**
     * Quita tildes, mayúsculas y signos: «L'Alcúdia» pasa a ser «l alcudia».
     */
    public static function normalizar(string $texto): string
    {
        return Texto::normalizar($texto);
    }

    /**
     * Al guardar el nombre se guarda también su versión para buscar.
     *
     * @return Attribute<string, string>
     */
    protected function nombre(): Attribute
    {
        return Attribute::make(
            set: fn (string $valor) => [
                'nombre' => $valor,
                'nombre_busqueda' => self::normalizar($valor),
            ],
        );
    }
}
