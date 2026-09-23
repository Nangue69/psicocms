<?php

namespace App\Http\Requests\Panel;

use App\Support\HtmlSeguro;
use Illuminate\Foundation\Http\FormRequest;

class GuardarPlantillaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'titulo' => trim((string) $this->input('titulo')),
            'contenido' => HtmlSeguro::limpiar($this->input('contenido')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:190'],
            'contenido' => ['required', 'string', 'max:500000'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El documento necesita un título.',
            'titulo.max' => 'El título puede tener como mucho 190 caracteres.',
            'contenido.required' => 'Escribe el texto del documento.',
        ];
    }
}
