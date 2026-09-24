<?php

namespace App\Http\Requests\Panel;

use App\Support\FrasesPublicas;
use Illuminate\Foundation\Http\FormRequest;

class GuardarFrasesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'frases' => ['required', 'array:'.implode(',', FrasesPublicas::claves())],
            'frases.*' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return ['frases.*.max' => 'Este texto es demasiado largo (máximo 300 caracteres).'];
    }
}
