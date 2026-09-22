<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disponibilidad_config', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->enum('modalidad', ['online', 'presencial'])->unique();
            $tabla->unsignedSmallInteger('duracion_minutos')->default(50);
            $tabla->boolean('descanso_activo')->default(false);
            $tabla->unsignedSmallInteger('descanso_minutos')->default(10);
            $tabla->time('hora_inicio')->default('09:00:00');
            $tabla->time('hora_fin')->default('20:00:00');
            $tabla->boolean('requiere_reconfiguracion')->default(false);
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disponibilidad_config');
    }
};
