<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarPlanRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'periodo' => trim((string) $this->input('periodo')) ?: 'sesión',
            'icono' => trim((string) $this->input('icono')) ?: 'fa-solid fa-video',
            'precio' => str_replace(',', '.', (string) $this->input('precio')),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'modalidad' => ['required', Rule::in(['online', 'presencial'])],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999'],
            'periodo' => ['required', 'string', 'max:40'],
            'icono' => ['required', 'string', 'max:60', 'regex:/^fa-[a-z0-9 -]+$/'],
            'caracteristicas' => ['nullable', 'array', 'max:12'],
            'caracteristicas.*' => ['nullable', 'string', 'max:190'],
            'destacado' => ['nullable', 'boolean'],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Lista de ventajas del plan, sin las lineas que se hayan dejado vacias.
     *
     * @return string[]
     */
    public function caracteristicas(): array
    {
        return collect($this->input('caracteristicas', []))
            ->map(fn ($linea) => trim((string) $linea))
            ->filter()
            ->values()
            ->all();
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del plan.',
            'modalidad.required' => 'Elige si el plan es online o presencial.',
            'precio.required' => 'Escribe el precio.',
            'precio.numeric' => 'El precio se escribe con números (por ejemplo: 50 o 50,00).',
            'periodo.required' => 'Escribe a qué corresponde el precio (por ejemplo: sesión).',
            'icono.regex' => 'El icono no es válido: elige uno de la lista.',
            'caracteristicas.max' => 'Puedes poner como mucho 12 ventajas.',
        ];
    }
}
