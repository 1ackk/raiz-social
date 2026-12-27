<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\AuthSession;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    /**
     * Crea la cuenta y deja la sesión iniciada.
     */
    public function store(RegisterRequest $request): JsonResponse
    {
        $user = new User([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'birth_date' => $request->validated('birth_date'),
            'municipality_id' => $request->validated('municipality_id'),
        ]);
        $user->privacy_accepted_at = now();

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            // Dos envíos a la vez con el mismo correo pasan los dos la validación
            throw ValidationException::withMessages(['email' => $request->messages()['email.unique']]);
        }

        AuthSession::start($request, $user);

        return (new UserResource($user))->response()->setStatusCode(201);
    }
}
