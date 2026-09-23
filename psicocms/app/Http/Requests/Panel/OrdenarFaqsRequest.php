<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class OrdenarFaqsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'orden' => ['required', 'array', 'max:200'],
            'orden.*' => ['required', 'integer', 'distinct', 'exists:faqs,id'],
        ];
    }
}
