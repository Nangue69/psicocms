{{--
    Avisos persistentes en todas las paginas del panel (se muestran hasta que se resuelven).
    En la pagina de Disponibilidad el aviso de reconfiguracion se pinta alli, con su boton.
--}}
@inject('disponibilidad', 'App\Services\DisponibilidadService')

@php
    $enDisponibilidad = request()->routeIs('panel.disponibilidad');
    $porReconfigurar = $enDisponibilidad ? [] : $disponibilidad->modalidadesPorReconfigurar();
    $modoVacaciones = $disponibilidad->modoVacaciones();
    $vueltaTexto = $modoVacaciones ? $disponibilidad->vueltaDeVacaciones()?->translatedFormat('l j \d\e F') : null;
@endphp

<div class="avisos-globales">
    <x-panel.aviso tipo="info" icono="fa-solid fa-plane-departure" titulo="Modo vacaciones activado"
                   data-aviso-modo-vacaciones :hidden="! $modoVacaciones">
        <span data-aviso-modo-vacaciones-texto>{{ \App\Http\Controllers\Panel\DisponibilidadController::textoAvisoVacaciones($vueltaTexto) }}</span>
        @unless ($enDisponibilidad)
            <a href="{{ route('panel.disponibilidad') }}">Cambiarlo</a>
        @endunless
    </x-panel.aviso>

    @foreach ($porReconfigurar as $modalidad)
        <x-panel.aviso tipo="atencion" titulo="Revisa tus huecos {{ $modalidad }}">
            Has cambiado la duración, el descanso o el horario de tus sesiones {{ $modalidad }}.
            <a href="{{ route('panel.disponibilidad', ['modalidad' => $modalidad]) }}">Revisa y confirma tus huecos de la semana</a>.
        </x-panel.aviso>
    @endforeach
</div>
