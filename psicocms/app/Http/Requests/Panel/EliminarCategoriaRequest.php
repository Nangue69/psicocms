<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EliminarCategoriaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'mover_a' => [
                'nullable',
                'integer',
                Rule::exists('categorias_blog', 'id'),
                Rule::notIn([$this->route('categoria')?->id]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mover_a.exists' => 'La categoría de destino ya no existe.',
            'mover_a.not_in' => 'Elige una categoría distinta a la que vas a borrar.',
        ];
    }
}
