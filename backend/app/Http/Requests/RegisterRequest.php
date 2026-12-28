<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public const int MINIMUM_AGE = 14;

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
        $latestBirthDate = now('Europe/Madrid')
            ->subYearsNoOverflow(self::MINIMUM_AGE)
            ->toDateString();

        return [
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'birth_date' => ['bail', 'required', 'date_format:Y-m-d', "before_or_equal:{$latestBirthDate}"],
            'municipality_id' => ['bail', 'required', 'integer', 'exists:municipalities,id'],
            'privacy_accepted' => ['required', 'accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $mustAccept = 'Tienes que aceptar la política de privacidad para registrarte.';

        return [
            'email.unique' => 'Ya hay una cuenta con este correo.',
            'birth_date.before_or_equal' => 'Tienes que tener al menos '.self::MINIMUM_AGE.' años para registrarte.',
            'municipality_id.exists' => 'Elige un municipio de la lista.',
            'privacy_accepted.required' => $mustAccept,
            'privacy_accepted.accepted' => $mustAccept,
        ];
    }
}
