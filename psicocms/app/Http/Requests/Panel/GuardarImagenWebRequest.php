<?php

namespace App\Http\Requests\Panel;

use App\Services\ImagenService;
use Illuminate\Foundation\Http\FormRequest;

class GuardarImagenWebRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(ImagenService::class)->existe((string) $this->route('clave'));
    }

    public function rules(): array
    {
        $hueco = app(ImagenService::class)->datos((string) $this->route('clave'));
        $minimo = $hueco['ancho_minimo'];

        return [
            'imagen' => [
                $this->tieneImagenGuardada() ? 'nullable' : 'required',
                'file', 'mimes:jpg,jpeg,png,webp', 'max:4096',
                "dimensions:min_width={$minimo},min_height=".(int) round($minimo * 0.5),
            ],
            'alt' => ['nullable', 'string', 'max:160'],
        ];
    }

    public function messages(): array
    {
        $minimo = app(ImagenService::class)->datos((string) $this->route('clave'))['ancho_minimo'];

        return [
            'imagen.required' => 'Elige la imagen que quieres subir.',
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen puede pesar como mucho 4 MB.',
            'imagen.dimensions' => "La imagen es demasiado pequeña: necesita al menos {$minimo} píxeles de ancho.",
            'alt.max' => 'La descripción de la imagen puede tener como mucho 160 caracteres.',
        ];
    }

    private function tieneImagenGuardada(): bool
    {
        return app(ImagenService::class)->personalizada((string) $this->route('clave'));
    }
}
