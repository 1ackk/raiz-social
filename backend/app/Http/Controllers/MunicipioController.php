<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuscarMunicipiosRequest;
use App\Http\Resources\MunicipioResource;
use App\Models\Municipality;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MunicipioController extends Controller
{
    /**
     * Busca municipios por nombre. Primero salen los que empiezan por el texto.
     */
    public function index(BuscarMunicipiosRequest $request): AnonymousResourceCollection
    {
        $buscar = $request->validated('buscar');

        $municipios = Municipality::query()
            ->where('search_name', 'like', "%{$buscar}%")
            ->orderByRaw('case when search_name like ? then 0 else 1 end', ["{$buscar}%"])
            ->orderBy('search_name')
            ->orderBy('id')
            ->limit(20)
            ->get();

        return MunicipioResource::collection($municipios);
    }
}
