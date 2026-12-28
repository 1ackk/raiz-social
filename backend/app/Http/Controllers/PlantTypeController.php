<?php

namespace App\Http\Controllers;

use App\Http\Resources\PlantTypeResource;
use App\Models\PlantType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PlantTypeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return PlantTypeResource::collection(PlantType::query()->orderBy('id')->get());
    }
}
