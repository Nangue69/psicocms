<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
            $tabla->date('fecha');
            $tabla->time('hora_inicio');
            $tabla->time('hora_fin');
            $tabla->enum('modalidad', ['online', 'presencial']);
            $tabla->enum('estado', ['pendiente', 'confirmada', 'completada', 'cancelada', 'no_asistio'])
                ->default('pendiente');
            $tabla->text('motivo')->nullable();
            $tabla->longText('notas_internas')->nullable();
            $tabla->enum('origen', ['publica', 'manual'])->default('manual');
            $tabla->timestamps();
            $tabla->softDeletes();

            $tabla->index(['fecha', 'hora_inicio']);
            $tabla->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
