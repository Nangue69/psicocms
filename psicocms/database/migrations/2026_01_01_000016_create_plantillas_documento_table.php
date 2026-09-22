<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantillas_documento', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('tipo', 60)->unique();
            $tabla->string('titulo');
            $tabla->longText('contenido')->nullable();
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantillas_documento');
    }
};
