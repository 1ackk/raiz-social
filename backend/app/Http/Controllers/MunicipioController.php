<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuscarMunicipiosRequest;
use App\Http\Resources\MunicipioResource;
use App\Models\Municipio;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MunicipioController extends Controller
{
    /**
     * Busca municipios por nombre. Primero salen los que empiezan por el texto.
     */
    public function index(BuscarMunicipiosRequest $request): AnonymousResourceCollection
    {
        $buscar = $request->validated('buscar');

        $municipios = Municipio::query()
            ->where('nombre_busqueda', 'like', "%{$buscar}%")
            ->orderByRaw('case when nombre_busqueda like ? then 0 else 1 end', ["{$buscar}%"])
            ->orderBy('nombre_busqueda')
            ->orderBy('id')
            ->limit(20)
            ->get();

        return MunicipioResource::collection($municipios);
    }
}
