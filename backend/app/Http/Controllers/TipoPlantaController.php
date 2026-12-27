<?php

namespace App\Http\Controllers;

use App\Http\Resources\TipoPlantaResource;
use App\Models\PlantType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TipoPlantaController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TipoPlantaResource::collection(PlantType::query()->orderBy('id')->get());
    }
}
