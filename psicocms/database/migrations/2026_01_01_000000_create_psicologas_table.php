<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psicologas', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombre');
            $tabla->string('apellidos')->nullable();
            $tabla->string('email')->unique();
            $tabla->string('telefono', 30)->unique();
            $tabla->string('password');
            $tabla->string('avatar')->nullable();
            $tabla->enum('tema_panel', ['claro', 'oscuro'])->default('claro');
            $tabla->string('color_panel', 30)->default('azul');
            $tabla->rememberToken();
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psicologas');
    }
};
