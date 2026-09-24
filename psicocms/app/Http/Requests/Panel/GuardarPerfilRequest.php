<?php

namespace App\Http\Requests\Panel;

use App\Support\Telefono;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarPerfilRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'apellidos' => trim((string) $this->input('apellidos')),
            'email' => trim((string) $this->input('email')),
            'telefono' => Telefono::normalizar((string) $this->input('telefono')),
        ]);
    }

    public function rules(): array
    {
        $id = $this->user()->id;

        return [
            'nombre' => ['required', 'string', 'max:80'],
            'apellidos' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('psicologas', 'email')->ignore($id)],
            'telefono' => ['required', 'string', 'min:9', 'max:20', Rule::unique('psicologas', 'telefono')->ignore($id)],
            'avatar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=120,min_height=120'],
            'quitar_avatar' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe tu nombre.',
            'email.required' => 'El email es uno de tus tres datos de acceso: no puede quedar vacío.',
            'email.email' => 'Escribe una dirección de correo válida.',
            'email.unique' => 'Ese email ya está en uso.',
            'telefono.required' => 'El teléfono es uno de tus tres datos de acceso: no puede quedar vacío.',
            'telefono.min' => 'El teléfono parece demasiado corto.',
            'avatar.dimensions' => 'La foto es demasiado pequeña: necesita al menos 120 × 120 píxeles.',
            'avatar.max' => 'La foto puede pesar como mucho 4 MB.',
        ];
    }
}
