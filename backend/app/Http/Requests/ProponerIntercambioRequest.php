<?php

namespace App\Http\Requests;

use App\Enums\EstadoListing;
use App\Enums\TipoListing;
use App\Models\EspecieInvasora;
use App\Models\Planta;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProponerIntercambioRequest extends FormRequest
{
    public function authorize(): Response
    {
        return Gate::inspect('proponer', $this->route('listing'));
    }

    /**
     * Se ofrece una planta de «Mi jardín» o un listing propio, y solo una de las dos cosas.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $usuarioId = $this->user()->id;

        return [
            'planta_ofrecida_id' => [
                'bail', 'required_without:listing_ofrecido_id', 'prohibits:listing_ofrecido_id', 'nullable', 'integer',
                Rule::exists('plantas', 'id')->where('user_id', $usuarioId)->whereNull('deleted_at'),
            ],
            'listing_ofrecido_id' => [
                'bail', 'required_without:planta_ofrecida_id', 'prohibits:planta_ofrecida_id', 'nullable', 'integer',
                Rule::exists('listings', 'id')
                    ->where('user_id', $usuarioId)
                    ->where('estado', EstadoListing::Activo->value)
                    ->where('tipo', TipoListing::Ofrezco->value),
            ],
            'mensaje' => ['nullable', 'string', 'max:500'],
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
                if ($validator->errors()->isNotEmpty() || $this->isNotFilled('planta_ofrecida_id')) {
                    return;
                }

                $planta = Planta::query()->findOrFail($this->integer('planta_ofrecida_id'));

                if (EspecieInvasora::incluye($planta->especie)) {
                    $validator->errors()->add('planta_ofrecida_id', EspecieInvasora::MENSAJE);
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $falta = 'Elige una planta o un listing para ofrecer a cambio.';
        $sobra = 'Ofrece una planta o un listing, no las dos cosas.';

        return [
            'planta_ofrecida_id.required_without' => $falta,
            'listing_ofrecido_id.required_without' => $falta,
            'planta_ofrecida_id.prohibits' => $sobra,
            'listing_ofrecido_id.prohibits' => $sobra,
            'planta_ofrecida_id.exists' => 'Elige una planta de tu jardín.',
            'listing_ofrecido_id.exists' => 'Elige un listing tuyo que esté activo y sea de «ofrezco».',
        ];
    }
}
