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
 * @property int $plant_type_id
 * @property TipoListing $type
 * @property FormatoListing $format
 * @property string $species
 * @property string $description
 * @property EstadoListing $status
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read User $user
 * @property-read PlantType $plantType
 * @property-read Collection<int, ListingPhoto> $photos
 */
#[Fillable(['type', 'format', 'species', 'plant_type_id', 'description'])]
class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

    /**
     * Lo que muestra ListingResource, para cargarlo de una vez.
     */
    public const array RELATIONS = ['plantType', 'photos', 'user.municipality'];

    /**
     * Valores iniciales, para tenerlos también en el modelo recién creado.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'activo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => TipoListing::class,
            'format' => FormatoListing::class,
            'status' => EstadoListing::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<PlantType, $this>
     */
    public function plantType(): BelongsTo
    {
        return $this->belongsTo(PlantType::class);
    }

    /**
     * @return HasMany<ListingPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('id');
    }

    /**
     * Las propuestas que ha recibido.
     *
     * @return HasMany<Proposal, $this>
     */
    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }
}
