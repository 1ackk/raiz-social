<?php

namespace App\Http\Controllers;

use App\Enums\EstadoListing;
use App\Enums\EstadoPropuesta;
use App\Exceptions\ErrorDeNegocio;
use App\Http\Requests\FiltrarPropuestasRequest;
use App\Http\Requests\ProponerIntercambioRequest;
use App\Http\Resources\PropuestaResource;
use App\Models\Listing;
use App\Models\Propuesta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PropuestaController extends Controller
{
    private const int POR_PAGINA = 12;

    /**
     * «Mis intercambios»: las que he enviado y las que he recibido.
     */
    public function index(FiltrarPropuestasRequest $request): AnonymousResourceCollection
    {
        $usuarioId = $request->user()->id;
        $bandeja = $request->validated('bandeja');
        $estado = $request->validated('estado');

        $enviadas = fn (Builder $consulta) => $consulta->where('proponente_id', $usuarioId);
        $recibidas = fn (Builder $consulta) => $consulta->whereRelation('listing', 'user_id', $usuarioId);

        $propuestas = Propuesta::query()
            ->with(Propuesta::RELACIONES)
            ->where(match ($bandeja) {
                'enviadas' => $enviadas,
                'recibidas' => $recibidas,
                default => fn (Builder $consulta) => $consulta->where($enviadas)->orWhere($recibidas),
            })
            ->when($estado, fn (Builder $consulta) => $consulta->where('estado', $estado))
            ->latest()
            ->latest('id')
            ->paginate(self::POR_PAGINA)
            ->withQueryString();

        return PropuestaResource::collection($propuestas);
    }

    public function show(Propuesta $propuesta): PropuestaResource
    {
        Gate::authorize('ver', $propuesta);

        return new PropuestaResource($propuesta->load(Propuesta::RELACIONES));
    }

    /**
     * Propone un intercambio al dueño del listing.
     */
    public function store(ProponerIntercambioRequest $request, Listing $listing): JsonResponse
    {
        $propuesta = DB::transaction(function () use ($request, $listing) {
            // Bloquea la fila: si llegan dos propuestas a la vez, la segunda espera y ve la primera
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            if ($listing->estado !== EstadoListing::Activo) {
                throw ErrorDeNegocio::listingNoDisponible();
            }

            $existente = $listing->propuestas()
                ->where('proponente_id', $request->user()->id)
                ->where('estado', EstadoPropuesta::Pendiente)
                ->first();

            if ($existente !== null) {
                throw ErrorDeNegocio::propuestaDuplicada($existente->id);
            }

            $propuesta = $listing->propuestas()->make($request->validated());
            $propuesta->proponente()->associate($request->user());
            $propuesta->save();

            return $propuesta;
        });

        return (new PropuestaResource($propuesta->load(Propuesta::RELACIONES)))->response()->setStatusCode(201);
    }
}
