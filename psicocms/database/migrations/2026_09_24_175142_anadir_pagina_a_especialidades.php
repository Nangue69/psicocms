<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cada especialidad puede tener su propia pagina: su direccion y el texto donde se explica
 * en que consiste y como se trabaja. Mientras no haya contenido, la tarjeta no enlaza.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('especialidades', function (Blueprint $tabla) {
            $tabla->string('slug', 190)->nullable()->unique()->after('nombre');
            $tabla->longText('contenido')->nullable()->after('descripcion');
            $tabla->string('meta_titulo', 70)->nullable()->after('contenido');
            $tabla->string('meta_descripcion', 160)->nullable()->after('meta_titulo');
        });
    }

    public function down(): void
    {
        Schema::table('especialidades', function (Blueprint $tabla) {
            $tabla->dropUnique(['slug']);
            $tabla->dropColumn(['slug', 'contenido', 'meta_titulo', 'meta_descripcion']);
        });
    }
};
