<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GuardarCategoriaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'slug' => Str::slug((string) $this->input('slug'), '-', 'es') ?: null,
            'descripcion' => trim((string) $this->input('descripcion')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $categoria = $this->route('categoria');

        return [
            'nombre' => ['required', 'string', 'max:120', Rule::unique('categorias_blog', 'nombre')->ignore($categoria?->id)],
            'slug' => ['nullable', 'string', 'max:140'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre de la categoría.',
            'nombre.unique' => 'Ya tienes una categoría con ese nombre.',
            'nombre.max' => 'El nombre puede tener como mucho 120 caracteres.',
            'descripcion.max' => 'La descripción puede tener como mucho 255 caracteres.',
        ];
    }
}
