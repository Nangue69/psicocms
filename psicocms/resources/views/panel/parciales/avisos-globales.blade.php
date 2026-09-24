{{--
    Avisos persistentes en todas las paginas del panel (se muestran hasta que se resuelven).
    En la pagina de Disponibilidad el aviso de reconfiguracion se pinta alli, con su boton.
--}}
@inject('disponibilidad', 'App\Services\DisponibilidadService')
@inject('correo', 'App\Services\CorreoService')
@inject('ajustesPanel', 'App\Services\AjustesService')

@php
    $enDisponibilidad = request()->routeIs('panel.disponibilidad');
    $porReconfigurar = $enDisponibilidad ? [] : $disponibilidad->modalidadesPorReconfigurar();
    $modoVacaciones = $disponibilidad->modoVacaciones();
    $vueltaTexto = $modoVacaciones ? $disponibilidad->vueltaDeVacaciones()?->translatedFormat('l j \d\e F') : null;
    $sinCorreo = $ajustesPanel->booleano('seccion_reservas', true)
        && ! $correo->activo()
        && ! request()->routeIs('panel.config.email');
@endphp

<div class="avisos-globales">
    <x-panel.aviso tipo="info" icono="fa-solid fa-plane-departure" titulo="Modo vacaciones activado"
                   data-aviso-modo-vacaciones :hidden="! $modoVacaciones">
        <span data-aviso-modo-vacaciones-texto>{{ \App\Http\Controllers\Panel\DisponibilidadController::textoAvisoVacaciones($vueltaTexto) }}</span>
        @unless ($enDisponibilidad)
            <a href="{{ route('panel.disponibilidad') }}">Cambiarlo</a>
        @endunless
    </x-panel.aviso>

    @if ($sinCorreo)
        <x-panel.aviso tipo="info" icono="fa-regular fa-envelope" titulo="Aún no recibes avisos por correo">
            Las reservas se guardan igual en tu panel, pero no te llega ningún email cuando alguien pide cita.
            <a href="{{ route('panel.config.email') }}">Configúralo en un minuto</a>.
        </x-panel.aviso>
    @endif

    @foreach ($porReconfigurar as $modalidad)
        <x-panel.aviso tipo="atencion" titulo="Revisa tus huecos {{ $modalidad }}">
            Has cambiado la duración, el descanso o el horario de tus sesiones {{ $modalidad }}.
            <a href="{{ route('panel.disponibilidad', ['modalidad' => $modalidad]) }}">Revisa y confirma tus huecos de la semana</a>.
        </x-panel.aviso>
    @endforeach
</div>
