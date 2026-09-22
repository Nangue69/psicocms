<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisponibilidadSlot extends Model
{
    protected $table = 'disponibilidad_slots';

    protected $fillable = ['modalidad', 'dia_semana', 'hora_inicio'];
}
