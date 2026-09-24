<?php

use App\Http\Controllers\Auth\AccesoController;
use App\Http\Controllers\Instalacion\InstaladorController;
use App\Http\Controllers\Publico\BlogController;
use App\Http\Controllers\Publico\PublicoController;
use App\Http\Controllers\Publico\ReservaController;
use App\Http\Controllers\Publico\SitemapController;
use App\Http\Controllers\VistaPreviaController;
use App\Http\Controllers\Panel\Api\DisponibilidadApiController;
use App\Http\Controllers\Panel\Api\SubirImagenController;
use App\Http\Controllers\Panel\ArticuloController;
use App\Http\Controllers\Panel\CalendarioController;
use App\Http\Controllers\Panel\CategoriaBlogController;
use App\Http\Controllers\Panel\BuscadorController;
use App\Http\Controllers\Panel\CitaController;
use App\Http\Controllers\Panel\DisponibilidadController;
use App\Http\Controllers\Panel\DocumentoController;
use App\Http\Controllers\Panel\FaqController;
use App\Http\Controllers\Panel\RedController;
use App\Http\Controllers\Panel\SeccionesController;
use App\Http\Controllers\Panel\ServicioController;
use App\Http\Controllers\Panel\TemaController;
use App\Http\Controllers\Panel\PerfilController;
use App\Http\Controllers\Panel\PlanController;
use App\Http\Controllers\Panel\AyudaController;
use App\Http\Controllers\Panel\AparienciaController;
use App\Http\Controllers\Panel\ImagenWebController;
use App\Http\Controllers\Panel\InformacionController;
use App\Http\Controllers\Panel\EmailController;
use App\Http\Controllers\Panel\EspecialidadController;
use App\Http\Controllers\Panel\GuiaComponentesController;
use App\Http\Controllers\Panel\FraseController;
use App\Http\Controllers\Panel\HistoriaController;
use App\Http\Controllers\Panel\InicioController;
use App\Http\Controllers\Panel\PacienteController;
use App\Http\Controllers\Panel\PeriodoVacacionesController;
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

        // FASE 7 — Pacientes
        Route::get('pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
        Route::get('pacientes/nuevo', [PacienteController::class, 'crear'])->name('pacientes.crear');
        Route::post('pacientes', [PacienteController::class, 'guardar'])->name('pacientes.guardar');
        Route::get('pacientes/{paciente}', [PacienteController::class, 'ver'])->whereNumber('paciente')->name('pacientes.ver');
        Route::get('pacientes/{paciente}/editar', [PacienteController::class, 'editar'])->whereNumber('paciente')->name('pacientes.editar');
        Route::put('pacientes/{paciente}', [PacienteController::class, 'actualizar'])->whereNumber('paciente')->name('pacientes.actualizar');
        Route::delete('pacientes/{paciente}', [PacienteController::class, 'eliminar'])->whereNumber('paciente')->name('pacientes.eliminar');
        Route::post('pacientes/{paciente}/restaurar', [PacienteController::class, 'restaurar'])->whereNumber('paciente')->name('pacientes.restaurar');
        Route::get('api/pacientes/buscar', [PacienteController::class, 'buscar'])->name('api.pacientes.buscar');

        // FASE 15 — Configuracion avanzada y utilidades
        Route::get('web/frases', [FraseController::class, 'index'])->name('web.frases');
        Route::put('web/frases', [FraseController::class, 'guardar'])->name('web.frases.guardar');

        Route::get('web/redes', [RedController::class, 'index'])->name('web.redes');
        Route::put('web/redes', [RedController::class, 'guardar'])->name('web.redes.guardar');

        Route::get('config/email', [EmailController::class, 'index'])->name('config.email');
        Route::put('config/email', [EmailController::class, 'guardar'])->name('config.email.guardar');
        Route::post('config/email/probar', [EmailController::class, 'probar'])->name('config.email.probar');

        Route::get('perfil', [PerfilController::class, 'index'])->name('perfil');
        Route::put('perfil', [PerfilController::class, 'guardar'])->name('perfil.guardar');
        Route::put('perfil/password', [PerfilController::class, 'cambiarPassword'])->name('perfil.password');

        Route::get('buscar', BuscadorController::class)->name('buscar');
        Route::get('ayuda', AyudaController::class)->name('ayuda');

        // FASE 14 — Apariencia del panel y secciones activas
        Route::post('api/apariencia', [AparienciaController::class, 'guardar'])->name('apariencia.guardar');
        Route::get('config/secciones', [SeccionesController::class, 'index'])->name('config.secciones');
        Route::put('config/secciones', [SeccionesController::class, 'guardar'])->name('config.secciones.guardar');

        // FASE 13 — Imagenes de la web
        Route::get('web/imagenes', [ImagenWebController::class, 'index'])->name('web.imagenes');
        Route::post('web/imagenes/{clave}', [ImagenWebController::class, 'guardar'])
            ->where('clave', '[a-z_]+')->name('web.imagenes.guardar');
        Route::delete('web/imagenes/{clave}', [ImagenWebController::class, 'restaurar'])
            ->where('clave', '[a-z_]+')->name('web.imagenes.restaurar');

        // FASE 12 — Temas visuales
        Route::get('web/temas', [TemaController::class, 'index'])->name('web.temas');
        Route::post('web/temas/activar', [TemaController::class, 'activar'])->name('web.temas.activar');

        // FASE 11 — Informacion publica
        Route::get('web/informacion', [InformacionController::class, 'index'])->name('web.informacion');
        Route::put('web/informacion/{pestana}', [InformacionController::class, 'guardar'])
            ->where('pestana', 'identidad|contacto|sobre-mi|seo')->name('web.informacion.guardar');

        Route::get('web/servicios', [ServicioController::class, 'index'])->name('web.servicios');
        Route::get('web/servicios/nuevo', [ServicioController::class, 'crear'])->name('web.servicios.crear');
        Route::post('web/servicios', [ServicioController::class, 'guardar'])->name('web.servicios.guardar');
        Route::get('web/servicios/{servicio}/editar', [ServicioController::class, 'editar'])->whereNumber('servicio')->name('web.servicios.editar');
        Route::put('web/servicios/{servicio}', [ServicioController::class, 'actualizar'])->whereNumber('servicio')->name('web.servicios.actualizar');
        Route::delete('web/servicios/{servicio}', [ServicioController::class, 'eliminar'])->whereNumber('servicio')->name('web.servicios.eliminar');
        Route::patch('api/servicios/orden', [ServicioController::class, 'ordenar'])->name('api.servicios.orden');

        Route::get('web/especialidades', [EspecialidadController::class, 'index'])->name('web.especialidades');
        Route::post('web/especialidades', [EspecialidadController::class, 'guardar'])->name('web.especialidades.guardar');
        Route::put('web/especialidades/{especialidad}', [EspecialidadController::class, 'actualizar'])->whereNumber('especialidad')->name('web.especialidades.actualizar');
        Route::delete('web/especialidades/{especialidad}', [EspecialidadController::class, 'eliminar'])->whereNumber('especialidad')->name('web.especialidades.eliminar');
        Route::patch('api/especialidades/orden', [EspecialidadController::class, 'ordenar'])->name('api.especialidades.orden');

        Route::get('web/planes', [PlanController::class, 'index'])->name('web.planes');
        Route::get('web/planes/nuevo', [PlanController::class, 'crear'])->name('web.planes.crear');
        Route::post('web/planes', [PlanController::class, 'guardar'])->name('web.planes.guardar');
        Route::get('web/planes/{plan}/editar', [PlanController::class, 'editar'])->whereNumber('plan')->name('web.planes.editar');
        Route::put('web/planes/{plan}', [PlanController::class, 'actualizar'])->whereNumber('plan')->name('web.planes.actualizar');
        Route::delete('web/planes/{plan}', [PlanController::class, 'eliminar'])->whereNumber('plan')->name('web.planes.eliminar');
        Route::patch('api/planes/orden', [PlanController::class, 'ordenar'])->name('api.planes.orden');

        // FASE 10 — Preguntas frecuentes
        Route::get('preguntas-frecuentes', [FaqController::class, 'index'])->name('faqs');
        Route::get('preguntas-frecuentes/nueva', [FaqController::class, 'crear'])->name('faqs.crear');
        Route::post('preguntas-frecuentes', [FaqController::class, 'guardar'])->name('faqs.guardar');
        Route::get('preguntas-frecuentes/{faq}/editar', [FaqController::class, 'editar'])->whereNumber('faq')->name('faqs.editar');
        Route::put('preguntas-frecuentes/{faq}', [FaqController::class, 'actualizar'])->whereNumber('faq')->name('faqs.actualizar');
        Route::delete('preguntas-frecuentes/{faq}', [FaqController::class, 'eliminar'])->whereNumber('faq')->name('faqs.eliminar');
        Route::patch('api/faqs/orden', [FaqController::class, 'ordenar'])->name('api.faqs.orden');
        Route::patch('api/faqs/{faq}/activa', [FaqController::class, 'activa'])->whereNumber('faq')->name('api.faqs.activa');

        // FASE 9 — Documentos de proteccion de datos
        Route::get('config/documentos', [DocumentoController::class, 'editar'])->name('config.documentos');
        Route::put('config/documentos', [DocumentoController::class, 'guardar'])->name('config.documentos.guardar');
        Route::get('config/documentos/pdf', [DocumentoController::class, 'vacia'])->name('config.documentos.pdf');
        Route::get('pacientes/{paciente}/documento/{tipo}', [DocumentoController::class, 'dePaciente'])
            ->whereNumber('paciente')->where('tipo', '[a-z_]+')->name('pacientes.documento');
        Route::post('pacientes/{paciente}/consentimiento', [DocumentoController::class, 'consentimiento'])
            ->whereNumber('paciente')->name('pacientes.consentimiento');

        // FASE 8 — Historias clinicas (datos de salud: adjuntos fuera de public/)
        Route::get('historias', [HistoriaController::class, 'index'])->name('historias.index');
        Route::get('pacientes/{paciente}/historia', [HistoriaController::class, 'porPaciente'])
            ->whereNumber('paciente')->name('pacientes.historia');
        Route::get('pacientes/{paciente}/historia/nueva', [HistoriaController::class, 'crear'])
            ->whereNumber('paciente')->name('historias.crear');
        Route::post('pacientes/{paciente}/historia', [HistoriaController::class, 'guardar'])
            ->whereNumber('paciente')->name('historias.guardar');
        Route::get('historias/{sesion}/editar', [HistoriaController::class, 'editar'])
            ->whereNumber('sesion')->name('historias.editar');
        Route::put('historias/{sesion}', [HistoriaController::class, 'actualizar'])
            ->whereNumber('sesion')->name('historias.actualizar');
        Route::delete('historias/{sesion}', [HistoriaController::class, 'eliminar'])
            ->whereNumber('sesion')->name('historias.eliminar');
        Route::get('historias/adjunto/{adjunto}', [HistoriaController::class, 'adjunto'])
            ->whereNumber('adjunto')->name('historias.adjunto');
        Route::delete('historias/adjunto/{adjunto}', [HistoriaController::class, 'eliminarAdjunto'])
            ->whereNumber('adjunto')->name('historias.adjunto.eliminar');

        // FASE 6 — Blog y editor
        Route::get('blog/articulos', [ArticuloController::class, 'index'])->name('blog.articulos');
        Route::get('blog/articulos/nuevo', [ArticuloController::class, 'crear'])->name('blog.articulos.crear');
        Route::post('blog/articulos', [ArticuloController::class, 'guardar'])->name('blog.articulos.guardar');
        Route::get('blog/articulos/{articulo}/editar', [ArticuloController::class, 'editar'])->whereNumber('articulo')->name('blog.articulos.editar');
        Route::put('blog/articulos/{articulo}', [ArticuloController::class, 'actualizar'])->whereNumber('articulo')->name('blog.articulos.actualizar');
        Route::delete('blog/articulos/{articulo}', [ArticuloController::class, 'eliminar'])->whereNumber('articulo')->name('blog.articulos.eliminar');
        Route::get('blog/categorias', [CategoriaBlogController::class, 'index'])->name('blog.categorias');
        Route::post('blog/categorias', [CategoriaBlogController::class, 'guardar'])->name('blog.categorias.guardar');
        Route::put('blog/categorias/{categoria}', [CategoriaBlogController::class, 'actualizar'])->whereNumber('categoria')->name('blog.categorias.actualizar');
        Route::delete('blog/categorias/{categoria}', [CategoriaBlogController::class, 'eliminar'])->whereNumber('categoria')->name('blog.categorias.eliminar');
        Route::patch('api/blog/categorias/orden', [CategoriaBlogController::class, 'ordenar'])->name('api.blog.categorias.orden');
        Route::get('api/blog/slug', [ArticuloController::class, 'slug'])->name('api.blog.slug');
        Route::post('api/subir-imagen', SubirImagenController::class)->middleware('throttle:60,1')->name('api.subir-imagen');

        Route::get('api/disponibilidad', DisponibilidadApiController::class)->name('api.disponibilidad');
        Route::get('api/pacientes/por-telefono', [CitaController::class, 'pacientePorTelefono'])->name('api.pacientes.telefono');

    });

    /*
    |--------------------------------------------------------------------------
    | Web publica (FASES 16 a 18)
    |--------------------------------------------------------------------------
    */

    Route::get('/vista-previa/{tema}', VistaPreviaController::class)
        ->middleware('auth')->where('tema', '[a-z0-9_-]+')->name('vista.previa');

    Route::get('/', [PublicoController::class, 'inicio'])->name('publico.inicio');

    Route::get('sitemap.xml', [SitemapController::class, 'sitemap'])->name('publico.sitemap');
    Route::get('robots.txt', [SitemapController::class, 'robots'])->name('publico.robots');

    // Una ruta por pagina: las que dependen de un interruptor del panel dan 404 si esta apagado.
    // En modo landing todas redirigen (301) a su ancla de la portada.
    foreach (App\Support\PaginasPublicas::conUri() as $clave => $pagina) {
        if ($clave === 'blog') {
            continue;
        }

        $ruta = Route::get($pagina['uri'], [PublicoController::class, 'pagina'])
            ->defaults('pagina', $clave)
            ->name('publico.'.$clave);

        if ($pagina['seccion']) {
            $ruta->middleware('seccion:'.$pagina['seccion']);
        }
    }

    Route::get('servicios/{servicio:slug}', [PublicoController::class, 'servicio'])
        ->middleware('seccion:servicios')->name('publico.servicio');

    Route::get('especialidades/{especialidad:slug}', [PublicoController::class, 'especialidad'])
        ->middleware('seccion:especialidades')->name('publico.especialidad');

    /*
    | Blog publico (FASE 18). El listado, el filtro por categoria y cada articulo.
    */
    Route::middleware('seccion:blog')->group(function () {
        Route::get('blog', [BlogController::class, 'index'])->name('publico.blog');

        Route::get('blog/categoria/{categoria:slug}', [BlogController::class, 'categoria'])
            ->name('publico.blog.categoria');

        Route::get('blog/{articulo:slug}', [BlogController::class, 'articulo'])->name('publico.articulo');
    });

    /*
    | Reservas publicas (FASE 17). Solo existen si la psicologa tiene las reservas encendidas.
    */
    Route::middleware('seccion:reservas')->group(function () {
        Route::get('api/disponibilidad/mes', [ReservaController::class, 'mes'])
            ->middleware('throttle:60,1')->name('publico.api.mes');

        Route::get('api/disponibilidad/dia', [ReservaController::class, 'dia'])
            ->middleware('throttle:60,1')->name('publico.api.dia');

        Route::post('pedir-cita', [ReservaController::class, 'reservar'])
            ->middleware('throttle:5,1')->name('publico.reservar');

        Route::get('cita/{cita}/calendario.ics', [ReservaController::class, 'ics'])
            ->middleware('signed')->whereNumber('cita')->name('publico.cita.ics');
    });
});
