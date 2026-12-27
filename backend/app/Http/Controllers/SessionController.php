<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\AuthSession;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class SessionController extends Controller
{
    private const int ATTEMPTS_PER_MINUTE = 5;

    /**
     * Inicia sesión. Solo cuentan para el límite los intentos fallidos.
     */
    public function store(LoginRequest $request): UserResource
    {
        $key = 'login:'.$request->validated('email').'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::ATTEMPTS_PER_MINUTE)) {
            throw new ThrottleRequestsException(headers: ['Retry-After' => RateLimiter::availableIn($key)]);
        }

        $guard = Auth::guard('web');

        // Comprueba sin iniciar sesión, y tarda lo mismo exista o no el correo
        if (! $guard->validate($request->validated())) {
            RateLimiter::hit($key);

            throw BusinessException::invalidCredentials();
        }

        RateLimiter::clear($key);

        /** @var User $user */
        $user = $guard->getLastAttempted();

        // Después de la contraseña: a quien no la sabe no se le dice que está suspendida
        if ($user->isSuspended()) {
            throw BusinessException::accountSuspended();
        }

        AuthSession::start($request, $user);

        return new UserResource($user);
    }

    /**
     * Cierra la sesión.
     */
    public function destroy(Request $request): Response
    {
        AuthSession::end($request);

        return response()->noContent();
    }
}
