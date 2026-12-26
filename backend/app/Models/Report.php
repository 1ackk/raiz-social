<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reporte de un listing, un usuario o un mensaje, con su resolución (HU-12 y HU-13).
 *
 * @property int $id
 * @property int $reporter_id
 * @property string $reported_type `listing`, `usuario` o `mensaje`
 * @property int $reported_id identificador de lo reportado, según `reported_type`
 * @property int $reported_user_id
 * @property string $reason
 * @property string|null $details
 * @property string $status `pendiente` o `resuelto`
 * @property string|null $action
 * @property string|null $resolution_note
 * @property int|null $moderator_id
 * @property CarbonInterface|null $resolved_at
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read User $reporter
 * @property-read User $reportedUser
 * @property-read User|null $moderator
 */
// Solo lo que rellena quien reporta: la resolución la escribe el moderador
#[Fillable(['reported_type', 'reported_id', 'reason', 'details'])]
class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;

    /**
     * Valores iniciales, para tenerlos también en el modelo recién creado.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pendiente',
    ];

    /**
     * Conversión de tipos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * Relaciones: quien reporta.
     *
     * @return BelongsTo<User, $this>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * La persona reportada.
     *
     * @return BelongsTo<User, $this>
     */
    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Quien lo resuelve.
     *
     * @return BelongsTo<User, $this>
     */
    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
