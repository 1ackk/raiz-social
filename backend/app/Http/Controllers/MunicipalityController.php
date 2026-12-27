<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchMunicipalitiesRequest;
use App\Http\Resources\MunicipalityResource;
use App\Models\Municipality;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MunicipalityController extends Controller
{
    /**
     * Busca municipios por nombre. Primero salen los que empiezan por el texto.
     */
    public function index(SearchMunicipalitiesRequest $request): AnonymousResourceCollection
    {
        $search = $request->validated('search');

        $municipalities = Municipality::query()
            ->where('search_name', 'like', "%{$search}%")
            ->orderByRaw('case when search_name like ? then 0 else 1 end', ["{$search}%"])
            ->orderBy('search_name')
            ->orderBy('id')
            ->limit(20)
            ->get();

        return MunicipalityResource::collection($municipalities);
    }
}
