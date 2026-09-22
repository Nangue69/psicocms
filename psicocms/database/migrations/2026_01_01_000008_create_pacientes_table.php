<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('telefono', 30)->unique();
            $tabla->string('nombre');
            $tabla->string('apellidos')->nullable();
            $tabla->string('email')->nullable();
            $tabla->date('fecha_nacimiento')->nullable();
            $tabla->enum('genero', ['mujer', 'hombre', 'otro', 'sin_especificar'])->default('sin_especificar');
            $tabla->string('dni', 20)->nullable();
            $tabla->string('direccion')->nullable();
            $tabla->string('ciudad', 120)->nullable();
            $tabla->enum('estado', ['activo', 'pausado', 'alta'])->default('activo');
            $tabla->text('motivo_principal')->nullable();
            $tabla->longText('notas')->nullable();
            $tabla->boolean('consentimiento_datos')->default(false);
            $tabla->date('fecha_consentimiento')->nullable();
            $tabla->timestamps();
            $tabla->softDeletes();

            $tabla->index('estado');
            $tabla->index('nombre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
