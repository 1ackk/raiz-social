<?php

namespace App\Models;

use App\Enums\EstadoListing;
use App\Enums\FormatoListing;
use App\Enums\TipoListing;
use Carbon\CarbonInterface;
use Database\Factories\ListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property int $tipo_planta_id
 * @property TipoListing $tipo
 * @property FormatoListing $formato
 * @property string $especie
 * @property string $descripcion
 * @property EstadoListing $estado
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read User $usuario
 * @property-read TipoPlanta $tipoPlanta
 * @property-read Collection<int, FotoListing> $fotos
 */
#[Fillable(['tipo', 'formato', 'especie', 'tipo_planta_id', 'descripcion'])]
class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

    /**
     * Lo que muestra ListingResource, para cargarlo de una vez.
     */
    public const array RELACIONES = ['tipoPlanta', 'fotos', 'usuario.municipio'];

    /**
     * Valores iniciales, para tenerlos también en el modelo recién creado.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'estado' => 'activo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo' => TipoListing::class,
            'formato' => FormatoListing::class,
            'estado' => EstadoListing::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<TipoPlanta, $this>
     */
    public function tipoPlanta(): BelongsTo
    {
        return $this->belongsTo(TipoPlanta::class);
    }

    /**
     * @return HasMany<FotoListing, $this>
     */
    public function fotos(): HasMany
    {
        return $this->hasMany(FotoListing::class)->orderBy('id');
    }

    /**
     * Las propuestas que ha recibido.
     *
     * @return HasMany<Propuesta, $this>
     */
    public function propuestas(): HasMany
    {
        return $this->hasMany(Propuesta::class);
    }
}
