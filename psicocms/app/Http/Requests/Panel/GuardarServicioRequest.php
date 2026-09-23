<?php

namespace App\Http\Requests\Panel;

use App\Support\HtmlSeguro;
use Illuminate\Foundation\Http\FormRequest;

class GuardarServicioRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'titulo' => trim((string) $this->input('titulo')),
            'descripcion_corta' => trim((string) $this->input('descripcion_corta')) ?: null,
            'descripcion' => HtmlSeguro::limpiar($this->input('descripcion')) ?: null,
            'icono' => trim((string) $this->input('icono')) ?: 'fa-solid fa-heart',
        ]);
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:190'],
            'descripcion_corta' => ['nullable', 'string', 'max:190'],
            'descripcion' => ['nullable', 'string', 'max:200000'],
            'icono' => ['required', 'string', 'max:60', 'regex:/^fa-[a-z0-9 -]+$/'],
            'imagen' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'quitar_imagen' => ['nullable', 'boolean'],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'Escribe el nombre del servicio.',
            'descripcion_corta.max' => 'La frase corta puede tener como mucho 190 caracteres.',
            'icono.required' => 'Elige un icono para el servicio.',
            'icono.regex' => 'El icono no es válido: elige uno de la lista.',
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen puede pesar como mucho 4 MB.',
        ];
    }
}
