<?php

namespace App\Http\Controllers;

use App\Http\Resources\UsuarioResource;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    /**
     * Devuelve el usuario con la sesión iniciada.
     */
    public function show(Request $request): UsuarioResource
    {
        return new UsuarioResource($request->user());
    }
}
