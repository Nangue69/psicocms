<?php

namespace App\Http\Requests\Instalacion;

use Illuminate\Foundation\Http\FormRequest;

class FotoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.image' => 'El archivo tiene que ser una imagen.',
            'foto.mimes' => 'La foto debe estar en formato JPG, PNG o WEBP.',
            'foto.max' => 'La foto no puede pesar más de 4 MB.',
        ];
    }
}
