<?php

namespace App\Http\Middleware;

use App\Exceptions\BusinessException;
use App\Models\User;
use App\Support\AuthSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    /**
     * Echa a quien han suspendido con la sesión ya iniciada.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && $user->isSuspended()) {
            AuthSession::end($request);

            throw BusinessException::accountSuspended();
        }

        return $next($request);
    }
}
