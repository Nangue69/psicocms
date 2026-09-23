<?php

namespace App\Http\Requests\Panel;

use App\Support\HtmlSeguro;
use Illuminate\Foundation\Http\FormRequest;

class GuardarFaqRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'pregunta' => trim((string) $this->input('pregunta')),
            'respuesta' => HtmlSeguro::limpiar($this->input('respuesta')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'pregunta' => ['required', 'string', 'max:255'],
            'respuesta' => ['required', 'string', 'max:100000'],
            'activa' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'pregunta.required' => 'Escribe la pregunta.',
            'pregunta.max' => 'La pregunta puede tener como mucho 255 caracteres.',
            'respuesta.required' => 'Escribe la respuesta que verán tus pacientes.',
        ];
    }
}
