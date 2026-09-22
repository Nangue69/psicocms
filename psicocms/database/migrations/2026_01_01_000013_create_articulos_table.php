<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articulos', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('categoria_id')->nullable()->constrained('categorias_blog')->nullOnDelete();
            $tabla->string('titulo');
            $tabla->string('slug')->unique();
            $tabla->text('extracto')->nullable();
            $tabla->longText('contenido')->nullable();
            $tabla->string('imagen')->nullable();
            $tabla->enum('estado', ['borrador', 'publicado'])->default('borrador');
            $tabla->timestamp('publicado_en')->nullable();
            $tabla->string('meta_titulo')->nullable();
            $tabla->string('meta_descripcion', 300)->nullable();
            $tabla->unsignedBigInteger('visitas')->default(0);
            $tabla->timestamps();

            $tabla->index(['estado', 'publicado_en']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articulos');
    }
};
