<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('especialidades', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombre');
            $tabla->string('icono', 60)->default('fa-solid fa-check');
            $tabla->text('descripcion')->nullable();
            $tabla->unsignedSmallInteger('orden')->default(0);
            $tabla->boolean('activa')->default(true);
            $tabla->timestamps();

            $tabla->index(['activa', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('especialidades');
    }
};
