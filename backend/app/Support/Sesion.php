<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Sesion
{
    /**
     * Inicia la sesión con un identificador nuevo, para que no sirva uno robado antes.
     */
    public static function iniciar(Request $request, User $usuario): void
    {
        Auth::guard('web')->login($usuario);

        // Solo hay sesión si la petición viene de la SPA
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }
    }

    public static function cerrar(Request $request): void
    {
        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }
}
