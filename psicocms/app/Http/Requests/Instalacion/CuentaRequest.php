<?php

namespace App\Http\Requests\Instalacion;

use App\Support\Telefono;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class CuentaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'telefono' => Telefono::normalizar($this->input('telefono')),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'apellidos' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'telefono' => ['required', 'digits_between:9,15'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe tu nombre.',
            'email.required' => 'Escribe tu email de acceso.',
            'email.email' => 'Ese email no tiene un formato válido.',
            'telefono.required' => 'Escribe tu teléfono de acceso.',
            'telefono.digits_between' => 'El teléfono debe tener solo números (entre 9 y 15 dígitos).',
            'password.required' => 'Escribe una contraseña.',
            'password.confirmed' => 'Las dos contraseñas no coinciden.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'apellidos' => 'apellidos',
            'email' => 'email',
            'telefono' => 'teléfono',
            'password' => 'contraseña',
        ];
    }
}
