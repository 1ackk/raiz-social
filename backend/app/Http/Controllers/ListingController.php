<?php

namespace App\Http\Controllers;

use App\Enums\ListingStatus;
use App\Enums\ProposalStatus;
use App\Exceptions\BusinessException;
use App\Http\Requests\FilterMyListingsRequest;
use App\Http\Requests\StoreListingRequest;
use App\Http\Resources\ListingResource;
use App\Models\Listing;
use App\Support\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ListingController extends Controller
{
    private const int PER_PAGE = 12;

    /**
     * Mis listings en cualquier estado, del más reciente al más antiguo.
     */
    public function mine(FilterMyListingsRequest $request): AnonymousResourceCollection
    {
        $filters = array_filter([
            'status' => $request->validated('status'),
            'type' => $request->validated('type'),
        ]);

        $listings = $request->user()->listings()
            ->with(Listing::RELATIONS)
            ->where($filters)
            ->latest()
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return ListingResource::collection($listings);
    }

    public function show(Listing $listing): ListingResource
    {
        Gate::authorize('view', $listing);

        return new ListingResource($listing->load(Listing::RELATIONS));
    }

    /**
     * Publica un listing con sus fotos.
     */
    public function store(StoreListingRequest $request): JsonResponse
    {
        $paths = [];

        try {
            /** @var UploadedFile $photo */
            foreach ($request->validated('photos') as $i => $photo) {
                $paths[] = Photo::store($photo, 'listings', "photos.{$i}");
            }

            $listing = DB::transaction(function () use ($request, $paths) {
                $listing = $request->user()->listings()->create([
                    'type' => $request->validated('type'),
                    'format' => $request->validated('format'),
                    'species' => $request->validated('species'),
                    'plant_type_id' => $request->validated('plant_type_id'),
                    'description' => $request->validated('description'),
                ]);
                $listing->photos()->createMany(array_map(fn (string $path) => ['path' => $path], $paths));

                return $listing;
            });
        } catch (Throwable $e) {
            // Que no queden fotos de un listing que no existe
            Storage::disk('public')->delete($paths);

            throw $e;
        }

        return (new ListingResource($listing->load(Listing::RELATIONS)))->response()->setStatusCode(201);
    }

    /**
     * Retira un listing y rechaza las propuestas pendientes que tenía.
     */
    public function withdraw(Listing $listing): ListingResource
    {
        Gate::authorize('withdraw', $listing);

        $listing = DB::transaction(function () use ($listing) {
            // Bloquea la fila: a la vez se puede estar aceptando una propuesta
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            if ($listing->status !== ListingStatus::Active) {
                throw BusinessException::listingNotActive();
            }

            $listing->status = ListingStatus::Withdrawn;
            $listing->save();

            $listing->proposals()
                ->where('status', ProposalStatus::Pending)
                ->update(['status' => ProposalStatus::Rejected]);

            return $listing;
        });

        return new ListingResource($listing->load(Listing::RELATIONS));
    }
}
