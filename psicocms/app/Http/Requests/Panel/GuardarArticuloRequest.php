<?php

namespace App\Http\Requests\Panel;

use App\Support\HtmlSeguro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GuardarArticuloRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $contenido = HtmlSeguro::limpiar($this->input('contenido'));

        $this->merge([
            'titulo' => trim((string) $this->input('titulo')),
            'slug' => Str::slug((string) $this->input('slug'), '-', 'es') ?: null,
            'extracto' => trim((string) $this->input('extracto')) ?: null,
            'contenido' => $contenido ?: null,
            'meta_titulo' => trim((string) $this->input('meta_titulo')) ?: null,
            'meta_descripcion' => trim((string) $this->input('meta_descripcion')) ?: null,
            'categoria_id' => $this->input('categoria_id') ?: null,
            'publicado_en' => $this->input('publicado_en') ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:190'],
            'extracto' => ['nullable', 'string', 'max:300'],
            'contenido' => ['nullable', 'required_if:estado,publicado', 'string', 'max:500000'],
            'categoria_id' => ['nullable', 'integer', 'exists:categorias_blog,id'],
            'estado' => ['required', Rule::in(['borrador', 'publicado'])],
            'publicado_en' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'imagen' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=600,min_height=300'],
            'quitar_imagen' => ['nullable', 'boolean'],
            'meta_titulo' => ['nullable', 'string', 'max:70'],
            'meta_descripcion' => ['nullable', 'string', 'max:160'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'Escribe el título del artículo.',
            'titulo.max' => 'El título es demasiado largo (máximo 200 caracteres).',
            'extracto.max' => 'El resumen puede tener como mucho 300 caracteres.',
            'contenido.required_if' => 'Para publicar el artículo, escribe su contenido (o guárdalo como borrador).',
            'categoria_id.exists' => 'Esa categoría ya no existe. Elige otra.',
            'estado.required' => 'Elige si lo guardas como borrador o lo publicas.',
            'publicado_en.date_format' => 'La fecha de publicación no es válida.',
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen puede pesar como mucho 4 MB.',
            'imagen.dimensions' => 'La imagen es demasiado pequeña: usa una de al menos 600 × 300 píxeles (mejor 1600 × 900).',
            'meta_titulo.max' => 'El título para Google puede tener como mucho 70 caracteres.',
            'meta_descripcion.max' => 'La descripción para Google puede tener como mucho 160 caracteres.',
        ];
    }
}
