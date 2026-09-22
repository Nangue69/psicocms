<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodos_vacaciones', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->date('fecha_inicio');
            $tabla->date('fecha_fin');
            $tabla->string('motivo')->nullable();
            $tabla->timestamps();

            $tabla->index(['fecha_inicio', 'fecha_fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodos_vacaciones');
    }
};
