<?php

namespace App\Http\Controllers;

use App\Enums\ListingStatus;
use App\Enums\ProposalStatus;
use App\Exceptions\BusinessException;
use App\Http\Requests\FilterProposalsRequest;
use App\Http\Requests\StoreProposalRequest;
use App\Http\Resources\ProposalResource;
use App\Models\Listing;
use App\Models\Proposal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ProposalController extends Controller
{
    private const int PER_PAGE = 12;

    /**
     * «Mis intercambios»: las que he enviado y las que he recibido.
     */
    public function index(FilterProposalsRequest $request): AnonymousResourceCollection
    {
        $userId = $request->user()->id;
        $box = $request->validated('box');
        $status = $request->validated('status');

        $sent = fn (Builder $query) => $query->where('proposer_id', $userId);
        $received = fn (Builder $query) => $query->whereRelation('listing', 'user_id', $userId);

        $proposals = Proposal::query()
            ->with(Proposal::RELATIONS)
            ->where(match ($box) {
                'sent' => $sent,
                'received' => $received,
                default => fn (Builder $query) => $query->where($sent)->orWhere($received),
            })
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->latest()
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return ProposalResource::collection($proposals);
    }

    public function show(Proposal $proposal): ProposalResource
    {
        Gate::authorize('view', $proposal);

        return new ProposalResource($proposal->load(Proposal::RELATIONS));
    }

    /**
     * Propone un intercambio al dueño del listing.
     */
    public function store(StoreProposalRequest $request, Listing $listing): JsonResponse
    {
        $proposal = DB::transaction(function () use ($request, $listing) {
            // Bloquea la fila: si llegan dos propuestas a la vez, la segunda espera y ve la primera
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            if ($listing->status !== ListingStatus::Active) {
                throw BusinessException::listingNotAvailable();
            }

            $existing = $listing->proposals()
                ->where('proposer_id', $request->user()->id)
                ->where('status', ProposalStatus::Pending)
                ->first();

            if ($existing !== null) {
                throw BusinessException::duplicateProposal($existing->id);
            }

            $proposal = $listing->proposals()->make([
                'offered_plant_id' => $request->validated('offered_plant_id'),
                'offered_listing_id' => $request->validated('offered_listing_id'),
                'message' => $request->validated('message'),
            ]);
            $proposal->proposer()->associate($request->user());
            $proposal->save();

            return $proposal;
        });

        return (new ProposalResource($proposal->load(Proposal::RELATIONS)))->response()->setStatusCode(201);
    }
}
