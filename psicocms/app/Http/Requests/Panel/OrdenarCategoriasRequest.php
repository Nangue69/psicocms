<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class OrdenarCategoriasRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'orden' => ['required', 'array', 'max:200'],
            'orden.*' => ['required', 'integer', 'distinct', 'exists:categorias_blog,id'],
        ];
    }
}
