<?php

namespace App\Http\Controllers;

use App\Exceptions\ErrorDeNegocio;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\User;
use App\Support\Sesion;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class SesionController extends Controller
{
    private const int INTENTOS_POR_MINUTO = 5;

    /**
     * Inicia sesión. Solo cuentan para el límite los intentos fallidos.
     */
    public function store(LoginRequest $request): UsuarioResource
    {
        $clave = 'login:'.$request->validated('email').'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($clave, self::INTENTOS_POR_MINUTO)) {
            throw new ThrottleRequestsException(headers: ['Retry-After' => RateLimiter::availableIn($clave)]);
        }

        $guard = Auth::guard('web');

        // Comprueba sin iniciar sesión, y tarda lo mismo exista o no el correo
        if (! $guard->validate($request->validated())) {
            RateLimiter::hit($clave);

            throw ErrorDeNegocio::credencialesIncorrectas();
        }

        RateLimiter::clear($clave);

        /** @var User $usuario */
        $usuario = $guard->getLastAttempted();

        // Después de la contraseña: a quien no la sabe no se le dice que está suspendida
        if ($usuario->estaSuspendido()) {
            throw ErrorDeNegocio::cuentaSuspendida();
        }

        Sesion::iniciar($request, $usuario);

        return new UsuarioResource($usuario);
    }

    /**
     * Cierra la sesión.
     */
    public function destroy(Request $request): Response
    {
        Sesion::cerrar($request);

        return response()->noContent();
    }
}
