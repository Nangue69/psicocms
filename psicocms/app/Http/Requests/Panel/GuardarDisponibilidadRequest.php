<?php

namespace App\Http\Requests\Panel;

use App\Services\DisponibilidadService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class GuardarDisponibilidadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'modalidad' => ['required', Rule::in(array_keys(DisponibilidadService::MODALIDADES))],
            'duracion_minutos' => ['required', 'integer', 'between:10,240'],
            'descanso_activo' => ['required', 'boolean'],
            'descanso_minutos' => ['exclude_unless:descanso_activo,1', 'required', 'integer', 'between:1,120'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'slots' => ['nullable', 'array'],
            'slots.*' => ['array'],
            'slots.*.*' => ['date_format:H:i'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->hasAny(['hora_inicio', 'hora_fin', 'duracion_minutos'])) {
                return;
            }

            $minutos = DisponibilidadService::aMinutos($this->input('hora_fin'))
                - DisponibilidadService::aMinutos($this->input('hora_inicio'));

            if ($minutos < (int) $this->input('duracion_minutos')) {
                $validator->errors()->add(
                    'hora_fin',
                    'Entre la hora de entrada y la de salida no cabe ni una sesión de '.$this->input('duracion_minutos').' minutos.'
                );
            }

            $diasValidos = array_keys(DisponibilidadService::DIAS);
            foreach (array_keys($this->input('slots', [])) as $dia) {
                if (! in_array((int) $dia, $diasValidos, true)) {
                    $validator->errors()->add('slots', 'La rejilla contiene un día que no existe.');
                    break;
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'duracion_minutos.required' => 'Indica cuántos minutos dura una sesión.',
            'duracion_minutos.between' => 'La sesión debe durar entre 10 y 240 minutos.',
            'descanso_minutos.required' => 'Indica cuántos minutos de descanso quieres entre sesiones.',
            'descanso_minutos.between' => 'El descanso debe estar entre 1 y 120 minutos.',
            'hora_inicio.required' => 'Indica a qué hora empiezas.',
            'hora_fin.required' => 'Indica tu hora de salida.',
            'hora_fin.after' => 'La hora de salida tiene que ser posterior a la de entrada.',
            '*.date_format' => 'La hora no tiene un formato válido (usa HH:MM).',
        ];
    }
}
