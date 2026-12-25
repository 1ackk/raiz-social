<?php

namespace App\Models;

use Database\Factories\TipoPlantaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nombre
 */
#[Fillable(['nombre'])]
class TipoPlanta extends Model
{
    /** @use HasFactory<TipoPlantaFactory> */
    use HasFactory;

    protected $table = 'tipos_planta';
}
