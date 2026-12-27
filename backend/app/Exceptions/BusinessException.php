<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

/**
 * Una regla del negocio impide la acción. Se responde con «message» y «code»,
 * el valor fijo con el que la SPA decide qué hacer (docs/api.md, apartado 1).
 */
class BusinessException extends RuntimeException
{
    /**
     * @param  array<string, mixed>  $data  campos que se añaden a la respuesta
     */
    public function __construct(
        public readonly string $errorCode,
        string $message,
        public readonly int $status = 409,
        public readonly array $data = [],
    ) {
        parent::__construct($message);
    }

    public static function invalidCredentials(): self
    {
        return new self('invalid_credentials', 'El correo o la contraseña no son correctos.', 422);
    }

    public static function accountSuspended(): self
    {
        return new self('account_suspended', 'Un moderador ha suspendido tu cuenta.', 403);
    }

    public static function listingNotActive(): self
    {
        return new self('listing_not_active', 'Este listing ya no está activo.');
    }

    public static function listingNotAvailable(): self
    {
        return new self('listing_not_available', 'Este listing ya no está disponible.');
    }

    public static function duplicateProposal(int $proposalId): self
    {
        return new self(
            'duplicate_proposal',
            'Ya tienes una propuesta pendiente para este listing.',
            data: ['proposal_id' => $proposalId],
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
            ['message' => $this->getMessage(), 'code' => $this->errorCode, ...$this->data],
            $this->status,
        );
    }
}
