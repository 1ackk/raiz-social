<?php

namespace App\Http\Requests;

use App\Enums\ProposalStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterProposalsRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'box' => ['nullable', 'string', 'in:received,sent'],
            'status' => ['nullable', Rule::enum(ProposalStatus::class)],
        ];
    }
}
