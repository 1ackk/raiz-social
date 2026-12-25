<?php

namespace App\Http\Controllers;

use App\Http\Resources\TipoPlantaResource;
use App\Models\TipoPlanta;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TipoPlantaController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TipoPlantaResource::collection(TipoPlanta::query()->orderBy('id')->get());
    }
}
