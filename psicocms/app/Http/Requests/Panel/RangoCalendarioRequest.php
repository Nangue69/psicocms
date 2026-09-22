<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class RangoCalendarioRequest extends FormRequest
{
    private const DIAS_MAXIMOS = 100;

    public function rules(): array
    {
        return [
            'desde' => ['required', 'date_format:Y-m-d'],
            'hasta' => ['required', 'date_format:Y-m-d', 'after:desde'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validador) {
                if ($validador->errors()->isNotEmpty()) {
                    return;
                }

                if ($this->desde()->diffInDays($this->hasta()) > self::DIAS_MAXIMOS) {
                    $validador->errors()->add('hasta', 'El rango de fechas es demasiado grande.');
                }
            },
        ];
    }

    public function desde(): Carbon
    {
        return Carbon::createFromFormat('Y-m-d', $this->input('desde'))->startOfDay();
    }

    /**
     * Dia siguiente al ultimo del rango (exclusivo, como lo envia FullCalendar).
     */
    public function hasta(): Carbon
    {
        return Carbon::createFromFormat('Y-m-d', $this->input('hasta'))->startOfDay();
    }
}
