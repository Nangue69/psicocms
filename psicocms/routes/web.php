<?php

use App\Http\Controllers\Auth\AccesoController;
use App\Http\Controllers\Instalacion\InstaladorController;
use App\Http\Controllers\Panel\Api\DisponibilidadApiController;
use App\Http\Controllers\Panel\CalendarioController;
use App\Http\Controllers\Panel\CitaController;
use App\Http\Controllers\Panel\DisponibilidadController;
use App\Http\Controllers\Panel\GuiaComponentesController;
use App\Http\Controllers\Panel\InicioController;
use App\Http\Controllers\Panel\PeriodoVacacionesController;
use App\Http\Controllers\Panel\SeccionPendienteController;
use App\Support\MenuPanel;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Instalacion (FASE 1)
|--------------------------------------------------------------------------
*/

Route::middleware('sin.instalar')->prefix('instalacion')->name('instalacion.')->group(function () {
    Route::get('/', fn () => redirect()->route('instalacion.paso', ['paso' => 1]));

    Route::get('paso/{paso}', [InstaladorController::class, 'mostrar'])
        ->whereNumber('paso')->name('paso');

    Route::post('probar-conexion', [InstaladorController::class, 'probarConexion'])->name('probar');
    Route::post('paso/1', [InstaladorController::class, 'guardarBaseDatos'])->name('guardar.1');
    Route::post('paso/2', [InstaladorController::class, 'guardarCuenta'])->name('guardar.2');
    Route::post('paso/3', [InstaladorController::class, 'guardarInformacion'])->name('guardar.3');
    Route::post('paso/4', [InstaladorController::class, 'guardarFoto'])->name('guardar.4');
    Route::post('finalizar', [InstaladorController::class, 'finalizar'])->name('finalizar');
});

Route::middleware('instalado')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Acceso de la psicologa (FASE 2)
    |--------------------------------------------------------------------------
    */

    Route::middleware('invitada')->group(function () {
        Route::get('/acceso-psicologa', [AccesoController::class, 'mostrar'])->name('acceso.formulario');
        Route::post('/acceso-psicologa', [AccesoController::class, 'entrar'])->name('acceso.entrar');
    });

    Route::post('/salir', [AccesoController::class, 'salir'])->middleware('auth')->name('acceso.salir');

    /*
    |--------------------------------------------------------------------------
    | Panel privado (FASE 3): todo requiere sesion
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->prefix('panel-psicologa')->name('panel.')->group(function () {
        Route::get('/', InicioController::class)->name('inicio');

        if (app()->environment('local')) {
            Route::get('componentes', GuiaComponentesController::class)->name('componentes');
        }

        // FASE 4 — Disponibilidad
        Route::get('disponibilidad', [DisponibilidadController::class, 'index'])->name('disponibilidad');
        Route::post('disponibilidad', [DisponibilidadController::class, 'guardar'])->name('disponibilidad.guardar');
        Route::post('disponibilidad/confirmar-huecos', [DisponibilidadController::class, 'confirmarHuecos'])->name('disponibilidad.confirmar');
        Route::post('disponibilidad/modo-vacaciones', [DisponibilidadController::class, 'modoVacaciones'])->name('disponibilidad.modo-vacaciones');
        Route::post('disponibilidad/vacaciones', [PeriodoVacacionesController::class, 'guardar'])->name('disponibilidad.vacaciones.guardar');
        Route::delete('disponibilidad/vacaciones/{periodo}', [PeriodoVacacionesController::class, 'eliminar'])
            ->whereNumber('periodo')->name('disponibilidad.vacaciones.eliminar');

        // FASE 4 — Citas
        Route::get('citas', [CitaController::class, 'index'])->name('citas.index');
        Route::get('citas/nueva', [CitaController::class, 'crear'])->name('citas.crear');
        Route::post('citas', [CitaController::class, 'guardar'])->name('citas.guardar');
        Route::get('citas/{cita}', [CitaController::class, 'ver'])->whereNumber('cita')->name('citas.ver');
        Route::get('citas/{cita}/editar', [CitaController::class, 'editar'])->whereNumber('cita')->name('citas.editar');
        Route::put('citas/{cita}', [CitaController::class, 'actualizar'])->whereNumber('cita')->name('citas.actualizar');
        Route::patch('citas/{cita}/estado', [CitaController::class, 'cambiarEstado'])->whereNumber('cita')->name('citas.estado');
        Route::delete('citas/{cita}', [CitaController::class, 'eliminar'])->whereNumber('cita')->name('citas.eliminar');

        // FASE 5 — Calendario
        Route::get('citas/calendario', [CalendarioController::class, 'index'])->name('citas.calendario');
        Route::get('api/calendario/citas', [CalendarioController::class, 'citas'])->name('api.calendario.citas');
        Route::get('api/calendario/bloqueos', [CalendarioController::class, 'bloqueos'])->name('api.calendario.bloqueos');
        Route::patch('api/calendario/citas/{cita}/mover', [CalendarioController::class, 'mover'])
            ->whereNumber('cita')->name('api.calendario.mover');

        Route::get('api/disponibilidad', DisponibilidadApiController::class)->name('api.disponibilidad');
        Route::get('api/pacientes/por-telefono', [CitaController::class, 'pacientePorTelefono'])->name('api.pacientes.telefono');

        // Secciones que se construyen en fases posteriores: cada fase sustituye la suya
        // por su ruta real con el mismo nombre (ver App\Support\MenuPanel::pendientes()).
        foreach (MenuPanel::pendientes() as $clave => $seccion) {
            Route::get($seccion['uri'], SeccionPendienteController::class)
                ->defaults('seccion', $clave)
                ->name(str_replace('panel.', '', $seccion['ruta']));
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Web publica (FASES 16 a 18)
    |--------------------------------------------------------------------------
    */

    Route::get('/', fn () => view('publico.provisional'))->name('publico.inicio');
});
