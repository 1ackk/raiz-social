<?php

namespace App\Http\Controllers;

use App\Enums\EstadoListing;
use App\Enums\EstadoPropuesta;
use App\Exceptions\ErrorDeNegocio;
use App\Http\Requests\FiltrarPropuestasRequest;
use App\Http\Requests\ProponerIntercambioRequest;
use App\Http\Resources\PropuestaResource;
use App\Models\Listing;
use App\Models\Proposal;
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

        $enviadas = fn (Builder $consulta) => $consulta->where('proposer_id', $usuarioId);
        $recibidas = fn (Builder $consulta) => $consulta->whereRelation('listing', 'user_id', $usuarioId);

        $propuestas = Proposal::query()
            ->with(Proposal::RELATIONS)
            ->where(match ($bandeja) {
                'enviadas' => $enviadas,
                'recibidas' => $recibidas,
                default => fn (Builder $consulta) => $consulta->where($enviadas)->orWhere($recibidas),
            })
            ->when($estado, fn (Builder $consulta) => $consulta->where('status', $estado))
            ->latest()
            ->latest('id')
            ->paginate(self::POR_PAGINA)
            ->withQueryString();

        return PropuestaResource::collection($propuestas);
    }

    public function show(Proposal $propuesta): PropuestaResource
    {
        Gate::authorize('ver', $propuesta);

        return new PropuestaResource($propuesta->load(Proposal::RELATIONS));
    }

    /**
     * Propone un intercambio al dueño del listing.
     */
    public function store(ProponerIntercambioRequest $request, Listing $listing): JsonResponse
    {
        $propuesta = DB::transaction(function () use ($request, $listing) {
            // Bloquea la fila: si llegan dos propuestas a la vez, la segunda espera y ve la primera
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            if ($listing->status !== EstadoListing::Activo) {
                throw ErrorDeNegocio::listingNoDisponible();
            }

            $existente = $listing->proposals()
                ->where('proposer_id', $request->user()->id)
                ->where('status', EstadoPropuesta::Pendiente)
                ->first();

            if ($existente !== null) {
                throw ErrorDeNegocio::propuestaDuplicada($existente->id);
            }

            $propuesta = $listing->proposals()->make([
                'offered_plant_id' => $request->validated('planta_ofrecida_id'),
                'offered_listing_id' => $request->validated('listing_ofrecido_id'),
                'message' => $request->validated('mensaje'),
            ]);
            $propuesta->proposer()->associate($request->user());
            $propuesta->save();

            return $propuesta;
        });

        return (new PropuestaResource($propuesta->load(Proposal::RELATIONS)))->response()->setStatusCode(201);
    }
}
