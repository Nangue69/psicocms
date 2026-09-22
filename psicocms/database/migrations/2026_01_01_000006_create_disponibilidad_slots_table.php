<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disponibilidad_slots', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->enum('modalidad', ['online', 'presencial']);
            $tabla->unsignedTinyInteger('dia_semana');
            $tabla->time('hora_inicio');
            $tabla->timestamps();

            $tabla->unique(['modalidad', 'dia_semana', 'hora_inicio'], 'slot_unico');
            $tabla->index(['modalidad', 'dia_semana']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disponibilidad_slots');
    }
};
