<?php

namespace App\Models;

use Database\Factories\PlantFactory;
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
 * @property string $name
 * @property string $species
 * @property string $photo
 * @property-read User $user
 */
#[Fillable(['name', 'species', 'photo'])]
class Plant extends Model
{
    /** @use HasFactory<PlantFactory> */
    use HasFactory, SoftDeletes;

    public function photoUrl(): string
    {
        return Storage::disk('public')->url($this->photo);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
