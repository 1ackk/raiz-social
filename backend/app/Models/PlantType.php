<?php

namespace App\Models;

use Database\Factories\PlantTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
#[Fillable(['name'])]
class PlantType extends Model
{
    /** @use HasFactory<PlantTypeFactory> */
    use HasFactory;

    protected $table = 'plant_types';
}
