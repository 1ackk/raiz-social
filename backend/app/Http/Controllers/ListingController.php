<?php

namespace App\Http\Controllers;

use App\Enums\EstadoListing;
use App\Enums\EstadoPropuesta;
use App\Exceptions\ErrorDeNegocio;
use App\Http\Requests\FiltrarMisListingsRequest;
use App\Http\Requests\PublicarListingRequest;
use App\Http\Resources\ListingResource;
use App\Models\Listing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ListingController extends Controller
{
    private const int POR_PAGINA = 12;

    /**
     * Mis listings en cualquier estado, del más reciente al más antiguo.
     */
    public function propios(FiltrarMisListingsRequest $request): AnonymousResourceCollection
    {
        $filtros = array_filter($request->validated());

        $listings = $request->user()->listings()
            ->with(Listing::RELACIONES)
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

        return new ListingResource($listing->load(Listing::RELACIONES));
    }

    /**
     * Publica un listing con sus fotos.
     */
    public function store(PublicarListingRequest $request): JsonResponse
    {
        $rutas = [];

        try {
            /** @var UploadedFile $foto */
            foreach ($request->validated('fotos') as $foto) {
                $rutas[] = $foto->store('listings', 'public')
                    ?: throw new RuntimeException('No se ha podido guardar la foto de un listing.');
            }

            $listing = DB::transaction(function () use ($request, $rutas) {
                $listing = $request->user()->listings()->create($request->safe()->except('fotos'));
                $listing->fotos()->createMany(array_map(fn (string $ruta) => ['ruta' => $ruta], $rutas));

                return $listing;
            });
        } catch (Throwable $e) {
            // Que no queden fotos de un listing que no existe
            Storage::disk('public')->delete($rutas);

            throw $e;
        }

        return (new ListingResource($listing->load(Listing::RELACIONES)))->response()->setStatusCode(201);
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

            if ($listing->estado !== EstadoListing::Activo) {
                throw ErrorDeNegocio::listingNoActivo();
            }

            $listing->estado = EstadoListing::Retirado;
            $listing->save();

            $listing->propuestas()
                ->where('estado', EstadoPropuesta::Pendiente)
                ->update(['estado' => EstadoPropuesta::Rechazada]);

            return $listing;
        });

        return new ListingResource($listing->load(Listing::RELACIONES));
    }
}
