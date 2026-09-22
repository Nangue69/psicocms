<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historia_adjuntos', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('sesion_id')->constrained('sesiones_historia')->cascadeOnDelete();
            $tabla->string('nombre_original');
            $tabla->string('ruta');
            $tabla->string('mime', 120);
            $tabla->unsignedBigInteger('tamanio')->default(0);
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historia_adjuntos');
    }
};
