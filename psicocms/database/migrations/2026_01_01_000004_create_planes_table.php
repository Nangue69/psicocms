<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planes', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombre');
            $tabla->enum('modalidad', ['online', 'presencial']);
            $tabla->decimal('precio', 8, 2)->default(0);
            $tabla->string('periodo', 40)->default('sesión');
            $tabla->json('caracteristicas')->nullable();
            $tabla->string('icono', 60)->default('fa-solid fa-video');
            $tabla->boolean('destacado')->default(false);
            $tabla->unsignedSmallInteger('orden')->default(0);
            $tabla->boolean('activo')->default(true);
            $tabla->timestamps();

            $tabla->index(['activo', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planes');
    }
};
