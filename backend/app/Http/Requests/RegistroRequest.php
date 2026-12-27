<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegistroRequest extends FormRequest
{
    public const int EDAD_MINIMA = 14;

    /**
     * El correo se guarda en minúsculas para que no haya dos cuentas con el mismo.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        // Con la fecha de España, no la UTC. Sin desbordar: 14 años antes de un
        // 29 de febrero es el 28, no el 1 de marzo.
        $nacidoComoTarde = now('Europe/Madrid')
            ->subYearsNoOverflow(self::EDAD_MINIMA)
            ->toDateString();

        return [
            'nombre' => ['required', 'string', 'max:60'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'fecha_nacimiento' => ['bail', 'required', 'date_format:Y-m-d', "before_or_equal:{$nacidoComoTarde}"],
            'municipio_id' => ['bail', 'required', 'integer', 'exists:municipalities,id'],
            'acepta_privacidad' => ['required', 'accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $aceptar = 'Tienes que aceptar la política de privacidad para registrarte.';

        return [
            'email.unique' => 'Ya hay una cuenta con este correo.',
            'fecha_nacimiento.before_or_equal' => 'Tienes que tener al menos '.self::EDAD_MINIMA.' años para registrarte.',
            'municipio_id.exists' => 'Elige un municipio de la lista.',
            'acepta_privacidad.required' => $aceptar,
            'acepta_privacidad.accepted' => $aceptar,
        ];
    }
}
