<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\RatingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Valoración que una parte de un intercambio completado deja a la otra (HU-09).
 *
 * @property int $id
 * @property int $proposal_id
 * @property int $author_id
 * @property int $rated_user_id
 * @property int $stars de 1 a 5
 * @property string|null $comment
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read Propuesta $proposal
 * @property-read User $author
 * @property-read User $ratedUser
 */
// Solo lo que se escribe en el formulario: las personas las pone el servidor
#[Fillable(['stars', 'comment'])]
class Rating extends Model
{
    /** @use HasFactory<RatingFactory> */
    use HasFactory;

    /**
     * Conversión de tipos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stars' => 'integer',
        ];
    }

    /**
     * El intercambio valorado.
     *
     * @return BelongsTo<Propuesta, $this>
     */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Propuesta::class, 'proposal_id');
    }

    /**
     * Quien valora.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Quien recibe la valoración.
     *
     * @return BelongsTo<User, $this>
     */
    public function ratedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rated_user_id');
    }
}
