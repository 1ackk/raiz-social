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
 * @property string $nombre
 * @property string $email
 * @property CarbonInterface|null $email_verified_at
 * @property string $password
 * @property CarbonInterface $fecha_nacimiento
 * @property int $municipio_id
 * @property string $rol
 * @property CarbonInterface $privacidad_aceptada_at
 * @property CarbonInterface|null $suspendido_at
 * @property string|null $photo
 * @property string|null $bio
 * @property string|null $remember_token
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read Municipio $municipio
 * @property-read Collection<int, Listing> $listings
 * @property-read Collection<int, Planta> $plantas
 * @property-read Collection<int, Rating> $writtenRatings
 * @property-read Collection<int, Rating> $receivedRatings
 * @property-read Collection<int, Message> $sentMessages
 * @property-read Collection<int, Report> $sentReports
 * @property-read Collection<int, Report> $receivedReports
 */
#[Fillable(['nombre', 'email', 'password', 'fecha_nacimiento', 'municipio_id'])]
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
        'rol' => 'usuario',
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
            'fecha_nacimiento' => 'date',
            'privacidad_aceptada_at' => 'datetime',
            'suspendido_at' => 'datetime',
        ];
    }

    public function estaSuspendido(): bool
    {
        return $this->suspendido_at !== null;
    }

    /**
     * @return BelongsTo<Municipio, $this>
     */
    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class);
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
     * @return HasMany<Planta, $this>
     */
    public function plantas(): HasMany
    {
        return $this->hasMany(Planta::class);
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
