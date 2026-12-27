<?php

namespace App\Http\Controllers;

use App\Enums\EstadoListing;
use App\Enums\EstadoPropuesta;
use App\Exceptions\ErrorDeNegocio;
use App\Http\Requests\FiltrarMisListingsRequest;
use App\Http\Requests\PublicarListingRequest;
use App\Http\Resources\ListingResource;
use App\Models\Listing;
use App\Support\Foto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ListingController extends Controller
{
    private const int POR_PAGINA = 12;

    /**
     * Mis listings en cualquier estado, del más reciente al más antiguo.
     */
    public function propios(FiltrarMisListingsRequest $request): AnonymousResourceCollection
    {
        $filtros = array_filter([
            'status' => $request->validated('estado'),
            'type' => $request->validated('tipo'),
        ]);

        $listings = $request->user()->listings()
            ->with(Listing::RELATIONS)
            ->where($filtros)
            ->latest()
            ->latest('id')
            ->paginate(self::POR_PAGINA)
            ->withQueryString();

        return ListingResource::collection($listings);
    }

    public function show(Listing $listing): ListingResource
    {
        Gate::authorize('ver', $listing);

        return new ListingResource($listing->load(Listing::RELATIONS));
    }

    /**
     * Publica un listing con sus fotos.
     */
    public function store(PublicarListingRequest $request): JsonResponse
    {
        $rutas = [];

        try {
            /** @var UploadedFile $foto */
            foreach ($request->validated('fotos') as $i => $foto) {
                $rutas[] = Foto::guardar($foto, 'listings', "fotos.{$i}");
            }

            $listing = DB::transaction(function () use ($request, $rutas) {
                $listing = $request->user()->listings()->create([
                    'type' => $request->validated('tipo'),
                    'format' => $request->validated('formato'),
                    'species' => $request->validated('especie'),
                    'plant_type_id' => $request->validated('tipo_planta_id'),
                    'description' => $request->validated('descripcion'),
                ]);
                $listing->photos()->createMany(array_map(fn (string $ruta) => ['path' => $ruta], $rutas));

                return $listing;
            });
        } catch (Throwable $e) {
            // Que no queden fotos de un listing que no existe
            Storage::disk('public')->delete($rutas);

            throw $e;
        }

        return (new ListingResource($listing->load(Listing::RELATIONS)))->response()->setStatusCode(201);
    }

    /**
     * Retira un listing y rechaza las propuestas pendientes que tenía.
     */
    public function retirar(Listing $listing): ListingResource
    {
        Gate::authorize('retirar', $listing);

        $listing = DB::transaction(function () use ($listing) {
            // Bloquea la fila: a la vez se puede estar aceptando una propuesta
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            if ($listing->status !== EstadoListing::Activo) {
                throw ErrorDeNegocio::listingNoActivo();
            }

            $listing->status = EstadoListing::Retirado;
            $listing->save();

            $listing->proposals()
                ->where('status', EstadoPropuesta::Pendiente)
                ->update(['status' => EstadoPropuesta::Rechazada]);

            return $listing;
        });

        return new ListingResource($listing->load(Listing::RELATIONS));
    }
}
