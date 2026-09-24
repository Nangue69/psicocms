<?php

namespace App\Http\Requests\Panel;

use App\Support\HtmlSeguro;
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
            'contenido' => HtmlSeguro::limpiar($this->input('contenido')) ?: null,
            'meta_titulo' => trim((string) $this->input('meta_titulo')) ?: null,
            'meta_descripcion' => trim((string) $this->input('meta_descripcion')) ?: null,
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
            'contenido' => ['nullable', 'string', 'max:200000'],
            'meta_titulo' => ['nullable', 'string', 'max:70'],
            'meta_descripcion' => ['nullable', 'string', 'max:160'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre de la especialidad.',
            'nombre.unique' => 'Ya tienes una especialidad con ese nombre.',
            'descripcion.max' => 'La descripción puede tener como mucho 500 caracteres.',
            'icono.regex' => 'El icono no es válido: elige uno de la lista.',
            'meta_titulo.max' => 'El título para Google puede tener como mucho 70 caracteres.',
            'meta_descripcion.max' => 'La descripción para Google puede tener como mucho 160 caracteres.',
        ];
    }
}
