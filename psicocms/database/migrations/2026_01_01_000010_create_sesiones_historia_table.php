<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones_historia', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
            $tabla->foreignId('cita_id')->nullable()->constrained('citas')->nullOnDelete();
            $tabla->date('fecha');
            $tabla->string('titulo')->nullable();
            $tabla->longText('contenido')->nullable();
            $tabla->timestamps();
            $tabla->softDeletes();

            $tabla->index(['paciente_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones_historia');
    }
};
