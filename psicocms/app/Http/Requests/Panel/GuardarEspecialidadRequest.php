<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarEspecialidadRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'descripcion' => trim((string) $this->input('descripcion')) ?: null,
            'icono' => trim((string) $this->input('icono')) ?: 'fa-solid fa-check',
        ]);
    }

    public function rules(): array
    {
        $especialidad = $this->route('especialidad');

        return [
            'nombre' => ['required', 'string', 'max:190', Rule::unique('especialidades', 'nombre')->ignore($especialidad?->id)],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'icono' => ['required', 'string', 'max:60', 'regex:/^fa-[a-z0-9 -]+$/'],
            'activa' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre de la especialidad.',
            'nombre.unique' => 'Ya tienes una especialidad con ese nombre.',
            'descripcion.max' => 'La descripción puede tener como mucho 500 caracteres.',
            'icono.regex' => 'El icono no es válido: elige uno de la lista.',
        ];
    }
}
