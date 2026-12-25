<?php

namespace App\Models;

use App\Enums\EstadoPropuesta;
use Carbon\CarbonInterface;
use Database\Factories\PropuestaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $listing_id
 * @property int $proponente_id
 * @property int|null $planta_ofrecida_id
 * @property int|null $listing_ofrecido_id
 * @property string|null $mensaje
 * @property EstadoPropuesta $estado
 * @property CarbonInterface|null $created_at
 * @property-read Listing $listing
 */
#[Fillable(['planta_ofrecida_id', 'listing_ofrecido_id', 'mensaje'])]
class Propuesta extends Model
{
    /** @use HasFactory<PropuestaFactory> */
    use HasFactory;

    /**
     * Valores iniciales, para tenerlos también en el modelo recién creado.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'estado' => 'pendiente',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estado' => EstadoPropuesta::class,
        ];
    }

    /**
     * @return BelongsTo<Listing, $this>
     */
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }
}
