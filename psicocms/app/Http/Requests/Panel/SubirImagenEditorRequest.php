<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class SubirImagenEditorRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'imagenes' => ['required', 'array', 'max:10'],
            'imagenes.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'imagenes.required' => 'No ha llegado ninguna imagen.',
            'imagenes.max' => 'Sube como mucho 10 imágenes a la vez.',
            'imagenes.*.mimes' => 'Solo se pueden subir imágenes JPG, PNG, WEBP o GIF.',
            'imagenes.*.max' => 'Cada imagen puede pesar como mucho 4 MB.',
        ];
    }
}
