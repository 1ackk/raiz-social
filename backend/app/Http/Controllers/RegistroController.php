<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\User;
use App\Support\Sesion;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class RegistroController extends Controller
{
    /**
     * Crea la cuenta y deja la sesión iniciada.
     */
    public function store(RegistroRequest $request): JsonResponse
    {
        $usuario = new User([
            'name' => $request->validated('nombre'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'birth_date' => $request->validated('fecha_nacimiento'),
            'municipality_id' => $request->validated('municipio_id'),
        ]);
        $usuario->privacy_accepted_at = now();

        try {
            $usuario->save();
        } catch (UniqueConstraintViolationException) {
            // Dos envíos a la vez con el mismo correo pasan los dos la validación
            throw ValidationException::withMessages(['email' => $request->messages()['email.unique']]);
        }

        Sesion::iniciar($request, $usuario);

        return (new UsuarioResource($usuario))->response()->setStatusCode(201);
    }
}
