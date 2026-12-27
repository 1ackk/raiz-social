<?php

namespace App\Http\Requests;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterMyListingsRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['nullable', Rule::enum(ListingStatus::class)],
            'type' => ['nullable', Rule::enum(ListingType::class)],
        ];
    }
}
