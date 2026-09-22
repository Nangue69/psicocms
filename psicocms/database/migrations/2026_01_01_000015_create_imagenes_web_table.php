<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagenes_web', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('clave', 80)->unique();
            $tabla->string('ruta');
            $tabla->string('alt')->nullable();
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagenes_web');
    }
};
