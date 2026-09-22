<?php

use App\Http\Controllers\Auth\AccesoController;
use App\Http\Controllers\Instalacion\InstaladorController;
use App\Http\Controllers\Panel\GuiaComponentesController;
use App\Http\Controllers\Panel\InicioController;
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
