<?php

namespace App\Models;

use Database\Factories\PlantaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Planta de «Mi jardín» (T20).
 *
 * @property int $id
 * @property int $user_id
 * @property string $nombre
 * @property string $especie
 * @property string $foto
 * @property-read User $usuario
 */
#[Fillable(['nombre', 'especie', 'foto'])]
class Planta extends Model
{
    /** @use HasFactory<PlantaFactory> */
    use HasFactory, SoftDeletes;

    public function fotoUrl(): string
    {
        return Storage::disk('public')->url($this->foto);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
