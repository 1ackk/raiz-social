<?php

namespace App\Http\Requests;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Models\InvasiveSpecies;
use App\Models\Plant;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreProposalRequest extends FormRequest
{
    public function authorize(): Response
    {
        return Gate::inspect('propose', $this->route('listing'));
    }

    /**
     * Se ofrece una planta de «Mi jardín» o un listing propio, y solo una de las dos cosas.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'offered_plant_id' => [
                'bail', 'required_without:offered_listing_id', 'prohibits:offered_listing_id', 'nullable', 'integer',
                Rule::exists('plants', 'id')->where('user_id', $userId)->whereNull('deleted_at'),
            ],
            'offered_listing_id' => [
                'bail', 'required_without:offered_plant_id', 'prohibits:offered_plant_id', 'nullable', 'integer',
                Rule::exists('listings', 'id')
                    ->where('user_id', $userId)
                    ->where('status', ListingStatus::Active->value)
                    ->where('type', ListingType::Offer->value),
            ],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Las plantas de «Mi jardín» no pasan por el bloqueo de invasoras al
     * añadirlas. Los listings ya lo pasaron al publicarse.
     *
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty() || $this->isNotFilled('offered_plant_id')) {
                    return;
                }

                $plant = Plant::query()->findOrFail($this->integer('offered_plant_id'));

                if (InvasiveSpecies::includes($plant->species)) {
                    $validator->errors()->add('offered_plant_id', InvasiveSpecies::MESSAGE);
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $missing = 'Elige una planta o un listing para ofrecer a cambio.';
        $both = 'Ofrece una planta o un listing, no las dos cosas.';

        return [
            'offered_plant_id.required_without' => $missing,
            'offered_listing_id.required_without' => $missing,
            'offered_plant_id.prohibits' => $both,
            'offered_listing_id.prohibits' => $both,
            'offered_plant_id.exists' => 'Elige una planta de tu jardín.',
            'offered_listing_id.exists' => 'Elige un listing tuyo que esté activo y sea de «ofrezco».',
        ];
    }
}
