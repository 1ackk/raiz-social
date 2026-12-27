<?php

namespace App\Models;

use App\Enums\EstadoPropuesta;
use Carbon\CarbonInterface;
use Database\Factories\PropuestaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $listing_id
 * @property int $proponente_id
 * @property int|null $planta_ofrecida_id
 * @property int|null $listing_ofrecido_id
 * @property string|null $mensaje
 * @property EstadoPropuesta $estado
 * @property CarbonInterface|null $accepted_at
 * @property CarbonInterface|null $owner_confirmed_at
 * @property CarbonInterface|null $proposer_confirmed_at
 * @property CarbonInterface|null $completed_at
 * @property CarbonInterface|null $cancelled_at
 * @property int|null $cancelled_by_id
 * @property CarbonInterface|null $created_at
 * @property-read Listing $listing
 * @property-read User $proponente
 * @property-read Planta|null $plantaOfrecida
 * @property-read Listing|null $listingOfrecido
 * @property-read User|null $cancelledBy
 * @property-read Collection<int, Rating> $ratings
 * @property-read Collection<int, Message> $messages
 */
#[Fillable(['planta_ofrecida_id', 'listing_ofrecido_id', 'mensaje'])]
class Propuesta extends Model
{
    /** @use HasFactory<PropuestaFactory> */
    use HasFactory;

    /**
     * Lo que muestra PropuestaResource, para cargarlo de una vez.
     */
    public const array RELACIONES = [
        'listing.fotos', 'listing.usuario', 'proponente', 'plantaOfrecida', 'listingOfrecido.fotos',
    ];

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
            'accepted_at' => 'datetime',
            'owner_confirmed_at' => 'datetime',
            'proposer_confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Listing, $this>
     */
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function proponente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proponente_id');
    }

    /**
     * Aunque la haya borrado después de «Mi jardín».
     *
     * @return BelongsTo<Planta, $this>
     */
    public function plantaOfrecida(): BelongsTo
    {
        return $this->belongsTo(Planta::class, 'planta_ofrecida_id')->withTrashed();
    }

    /**
     * @return BelongsTo<Listing, $this>
     */
    public function listingOfrecido(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'listing_ofrecido_id');
    }

    /**
     * Quien canceló el intercambio, si se canceló.
     *
     * @return BelongsTo<User, $this>
     */
    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by_id');
    }

    /**
     * Las valoraciones del intercambio: dos como máximo, una de cada parte.
     *
     * @return HasMany<Rating, $this>
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'proposal_id');
    }

    /**
     * La conversación entre las dos partes.
     *
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'proposal_id');
    }
}
