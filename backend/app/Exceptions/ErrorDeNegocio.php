<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

/**
 * Una regla del negocio impide la acción. Se responde con «message» y «codigo»,
 * el valor fijo con el que la SPA decide qué hacer (docs/api.md, apartado 1).
 */
class ErrorDeNegocio extends RuntimeException
{
    /**
     * @param  array<string, mixed>  $datos  campos que se añaden a la respuesta
     */
    public function __construct(
        public readonly string $codigo,
        string $mensaje,
        public readonly int $estado = 409,
        public readonly array $datos = [],
    ) {
        parent::__construct($mensaje);
    }

    public static function credencialesIncorrectas(): self
    {
        return new self('credenciales_incorrectas', 'El correo o la contraseña no son correctos.', 422);
    }

    public static function cuentaSuspendida(): self
    {
        return new self('cuenta_suspendida', 'Un moderador ha suspendido tu cuenta.', 403);
    }

    public static function listingNoActivo(): self
    {
        return new self('listing_no_activo', 'Este listing ya no está activo.');
    }

    public static function listingNoDisponible(): self
    {
        return new self('listing_no_disponible', 'Este listing ya no está disponible.');
    }

    public static function propuestaDuplicada(int $propuestaId): self
    {
        return new self(
            'propuesta_duplicada',
            'Ya tienes una propuesta pendiente para este listing.',
            datos: ['propuesta_id' => $propuestaId],
        );
    }

    /**
     * Es una respuesta normal, no un fallo: no se guarda en el log.
     */
    public function report(): bool
    {
        return true;
    }

    public function render(): JsonResponse
    {
        return response()->json(
            ['message' => $this->getMessage(), 'codigo' => $this->codigo, ...$this->datos],
            $this->estado,
        );
    }
}
