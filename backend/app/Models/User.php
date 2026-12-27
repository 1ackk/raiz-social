<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property CarbonInterface|null $email_verified_at
 * @property string $password
 * @property CarbonInterface $birth_date
 * @property int $municipality_id
 * @property string $role
 * @property CarbonInterface $privacy_accepted_at
 * @property CarbonInterface|null $suspended_at
 * @property string|null $photo
 * @property string|null $bio
 * @property string|null $remember_token
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read Municipality $municipality
 * @property-read Collection<int, Listing> $listings
 * @property-read Collection<int, Plant> $plants
 * @property-read Collection<int, Rating> $writtenRatings
 * @property-read Collection<int, Rating> $receivedRatings
 * @property-read Collection<int, Message> $sentMessages
 * @property-read Collection<int, Report> $sentReports
 * @property-read Collection<int, Report> $receivedReports
 */
#[Fillable(['name', 'email', 'password', 'birth_date', 'municipality_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Valores iniciales, para tenerlos también en el modelo recién creado.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'usuario',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'privacy_accepted_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    /**
     * @return BelongsTo<Municipality, $this>
     */
    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    /**
     * @return HasMany<Listing, $this>
     */
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    /**
     * Las plantas de «Mi jardín».
     *
     * @return HasMany<Plant, $this>
     */
    public function plants(): HasMany
    {
        return $this->hasMany(Plant::class);
    }

    /**
     * Los reportes que ha enviado.
     *
     * @return HasMany<Report, $this>
     */
    public function sentReports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    /**
     * Los reportes que otros han hecho sobre esta persona o su contenido.
     *
     * @return HasMany<Report, $this>
     */
    public function receivedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'reported_user_id');
    }

    /**
     * Las valoraciones que ha escrito.
     *
     * @return HasMany<Rating, $this>
     */
    public function writtenRatings(): HasMany
    {
        return $this->hasMany(Rating::class, 'author_id');
    }

    /**
     * Las valoraciones que ha recibido. De aquí sale su reputación.
     *
     * @return HasMany<Rating, $this>
     */
    public function receivedRatings(): HasMany
    {
        return $this->hasMany(Rating::class, 'rated_user_id');
    }

    /**
     * Los mensajes de chat que ha enviado.
     *
     * @return HasMany<Message, $this>
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'author_id');
    }
}
