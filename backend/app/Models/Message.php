<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\MessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mensaje del chat entre las dos partes de una propuesta (HU-14).
 *
 * @property int $id
 * @property int $proposal_id
 * @property int $author_id
 * @property string $body
 * @property CarbonInterface|null $read_at cuándo lo leyó la otra parte
 * @property CarbonInterface|null $removed_at con fecha, lo ha retirado un moderador
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read Propuesta $proposal
 * @property-read User $author
 */
// Solo el texto: la propuesta y el autor los pone el servidor
#[Fillable(['body'])]
class Message extends Model
{
    /** @use HasFactory<MessageFactory> */
    use HasFactory;

    /**
     * Conversión de tipos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'removed_at' => 'datetime',
        ];
    }

    /**
     * La propuesta de la conversación.
     *
     * @return BelongsTo<Propuesta, $this>
     */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Propuesta::class, 'proposal_id');
    }

    /**
     * Quien lo envía.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
