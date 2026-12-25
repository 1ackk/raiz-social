<?php

namespace App\Http\Middleware;

use App\Exceptions\ErrorDeNegocio;
use App\Models\User;
use App\Support\Sesion;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ComprobarCuentaActiva
{
    /**
     * Echa a quien han suspendido con la sesión ya iniciada.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if ($usuario instanceof User && $usuario->estaSuspendido()) {
            Sesion::cerrar($request);

            throw ErrorDeNegocio::cuentaSuspendida();
        }

        return $next($request);
    }
}
