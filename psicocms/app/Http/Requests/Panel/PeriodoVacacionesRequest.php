<?php

namespace App\Http\Requests\Panel;

use App\Models\PeriodoVacaciones;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PeriodoVacacionesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'fecha_inicio' => ['required', 'date_format:Y-m-d'],
            'fecha_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:fecha_inicio', 'after_or_equal:today'],
            'motivo' => ['nullable', 'string', 'max:120'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $solapado = PeriodoVacaciones::query()
                ->whereDate('fecha_inicio', '<=', $this->input('fecha_fin'))
                ->whereDate('fecha_fin', '>=', $this->input('fecha_inicio'))
                ->first();

            if ($solapado) {
                $validator->errors()->add('fecha_inicio', 'Esas fechas se solapan con otro periodo de vacaciones (del '
                    .$solapado->fecha_inicio->translatedFormat('j \d\e F').' al '
                    .$solapado->fecha_fin->translatedFormat('j \d\e F').').');
            }
        });
    }

    public function messages(): array
    {
        return [
            'fecha_inicio.required' => 'Elige el primer día de vacaciones.',
            'fecha_fin.required' => 'Elige el último día de vacaciones.',
            'fecha_fin.after_or_equal' => 'El último día no puede ser anterior al primero ni a hoy.',
            '*.date_format' => 'La fecha no tiene un formato válido.',
        ];
    }
}
