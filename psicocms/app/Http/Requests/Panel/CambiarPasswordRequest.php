<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CambiarPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'password_actual' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function after(): array
    {
        return [
            function ($validador) {
                if ($this->filled('password_actual')
                    && ! Hash::check($this->input('password_actual'), $this->user()->password)) {
                    $validador->errors()->add('password_actual', 'Esa no es tu contraseña actual.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'password_actual.required' => 'Escribe tu contraseña actual.',
            'password.required' => 'Escribe la contraseña nueva.',
            'password.confirmed' => 'Las dos contraseñas nuevas no coinciden.',
            'password.min' => 'La contraseña necesita al menos 8 caracteres.',
            'password.letters' => 'La contraseña debe incluir letras y números.',
            'password.numbers' => 'La contraseña debe incluir letras y números.',
        ];
    }
}
