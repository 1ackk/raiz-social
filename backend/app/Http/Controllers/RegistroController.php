<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class RegistroController extends Controller
{
    /**
     * Crea la cuenta y deja la sesión iniciada.
     */
    public function store(RegistroRequest $request): JsonResponse
    {
        $usuario = new User($request->safe()->except('acepta_privacidad'));
        $usuario->privacidad_aceptada_at = now();

        try {
            $usuario->save();
        } catch (UniqueConstraintViolationException) {
            // Dos envíos a la vez con el mismo correo pasan los dos la validación
            throw ValidationException::withMessages(['email' => $request->messages()['email.unique']]);
        }

        Auth::guard('web')->login($usuario);

        // Solo hay sesión si la petición viene de la SPA
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return (new UsuarioResource($usuario))->response()->setStatusCode(201);
    }
}
