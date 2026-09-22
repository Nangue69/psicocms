<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ajustes', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('clave', 120)->unique();
            $tabla->longText('valor')->nullable();
            $tabla->string('grupo', 60)->default('general');
            $tabla->enum('tipo', ['texto', 'html', 'bool', 'json', 'imagen', 'numero'])->default('texto');
            $tabla->timestamps();

            $tabla->index('grupo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajustes');
    }
};
