<?php

namespace App\Models;

use App\Enums\EstadoPropuesta;
use Carbon\CarbonInterface;
use Database\Factories\ProposalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $listing_id
 * @property int $proposer_id
 * @property int|null $offered_plant_id
 * @property int|null $offered_listing_id
 * @property string|null $message
 * @property EstadoPropuesta $status
 * @property CarbonInterface|null $accepted_at
 * @property CarbonInterface|null $owner_confirmed_at
 * @property CarbonInterface|null $proposer_confirmed_at
 * @property CarbonInterface|null $completed_at
 * @property CarbonInterface|null $cancelled_at
 * @property int|null $cancelled_by_id
 * @property CarbonInterface|null $created_at
 * @property-read Listing $listing
 * @property-read User $proposer
 * @property-read Plant|null $offeredPlant
 * @property-read Listing|null $offeredListing
 * @property-read User|null $cancelledBy
 * @property-read Collection<int, Rating> $ratings
 * @property-read Collection<int, Message> $messages
 */
#[Fillable(['offered_plant_id', 'offered_listing_id', 'message'])]
class Proposal extends Model
{
    /** @use HasFactory<ProposalFactory> */
    use HasFactory;

    /**
     * Lo que muestra PropuestaResource, para cargarlo de una vez.
     */
    public const array RELATIONS = [
        'listing.photos', 'listing.user', 'proposer', 'offeredPlant', 'offeredListing.photos',
    ];

    /**
     * Valores iniciales, para tenerlos también en el modelo recién creado.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pendiente',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => EstadoPropuesta::class,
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
    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposer_id');
    }

    /**
     * Aunque la haya borrado después de «Mi jardín».
     *
     * @return BelongsTo<Plant, $this>
     */
    public function offeredPlant(): BelongsTo
    {
        return $this->belongsTo(Plant::class, 'offered_plant_id')->withTrashed();
    }

    /**
     * @return BelongsTo<Listing, $this>
     */
    public function offeredListing(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'offered_listing_id');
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
