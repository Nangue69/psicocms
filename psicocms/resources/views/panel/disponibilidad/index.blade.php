@extends('panel.layouts.app')

@section('titulo', 'Disponibilidad')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/disponibilidad.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/disponibilidad.js') }}" defer></script>
@endpush

@push('modales')
    <x-panel.modal id="modal-sin-guardar" titulo="Tienes cambios sin guardar" icono="fa-solid fa-floppy-disk">
        <p>Has marcado o cambiado horarios que todavía no se han guardado. Si sales ahora, se perderán.</p>
        <x-slot:pie>
            <x-panel.boton variante="texto" data-cerrar-modal>Seguir editando</x-panel.boton>
            <x-panel.boton variante="fantasma" data-salir-sin-guardar>Salir sin guardar</x-panel.boton>
            <x-panel.boton icono="fa-solid fa-floppy-disk" data-guardar-y-salir>Guardar</x-panel.boton>
        </x-slot:pie>
    </x-panel.modal>
@endpush

@php
    use App\Services\DisponibilidadService;

    $etiquetas = ['online' => 'Online', 'presencial' => 'Presencial'];
    $iconos = ['online' => 'fa-solid fa-video', 'presencial' => 'fa-solid fa-couch'];
    $duracion = (int) old('duracion_minutos', $config->duracion_minutos);
    $descansoActivo = (bool) old('descanso_activo', $config->descanso_activo);
    $descansoMinutos = (int) old('descanso_minutos', $config->descanso_minutos);
    $horaInicio = old('hora_inicio', substr($config->hora_inicio, 0, 5));
    $horaFin = old('hora_fin', substr($config->hora_fin, 0, 5));
    $marcados = old('slots', $rejilla['marcados']);
    $totalMarcados = collect($marcados)->flatten()->count();
    $ritmoGuardado = [
        'duracion' => $config->duracion_minutos,
        'descanso_activo' => $config->descanso_activo,
        'descanso' => $config->descanso_minutos,
        'inicio' => substr($config->hora_inicio, 0, 5),
        'fin' => substr($config->hora_fin, 0, 5),
    ];
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Disponibilidad"
        subtitulo="Marca los días y horas en los que atiendes. Tu web solo ofrecerá estos huecos a tus pacientes, y el panel los usará al apuntar citas a mano." />

    @if (in_array($modalidad, $porReconfigurar, true))
        <x-panel.aviso tipo="atencion" titulo="Revisa tus huecos {{ $modalidad }}" class="disponibilidad__aviso">
            Has cambiado la duración, el descanso o el horario de tus sesiones {{ $modalidad }}, así que tus huecos de la
            semana han cambiado. Revisa la rejilla de abajo: marca los que quieras y guarda, o confirma que ya están bien.
            <form method="POST" action="{{ route('panel.disponibilidad.confirmar') }}" class="disponibilidad__confirmar">
                @csrf
                <input type="hidden" name="modalidad" value="{{ $modalidad }}">
                <x-panel.boton tipo="submit" variante="fantasma" tamano="pequeno" icono="fa-solid fa-check">
                    Mis huecos están bien
                </x-panel.boton>
            </form>
        </x-panel.aviso>
    @endif

    <nav class="pestanas" aria-label="Modalidad">
        @foreach ($etiquetas as $clave => $texto)
            <a href="{{ route('panel.disponibilidad', ['modalidad' => $clave]) }}"
               @class(['pestanas__enlace', 'pestanas__enlace--activa' => $clave === $modalidad])
               @if ($clave === $modalidad) aria-current="page" @endif data-pestana>
                <i class="{{ $iconos[$clave] }}" aria-hidden="true"></i> {{ $texto }}
                @if (in_array($clave, $porReconfigurar, true))
                    <span class="pestanas__punto" title="Tienes huecos por revisar"></span>
                @endif
            </a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('panel.disponibilidad.guardar') }}" id="formulario-disponibilidad"
          class="disponibilidad" data-disponibilidad novalidate
          data-guardado='@json($ritmoGuardado)'
          data-dias='@json(DisponibilidadService::DIAS)'
          data-dias-cortos='@json(DisponibilidadService::DIAS_CORTOS)'
          data-modalidad="{{ $modalidad }}">
        @csrf
        <input type="hidden" name="modalidad" value="{{ $modalidad }}">

        <div class="disponibilidad__ajustes">
            <x-panel.tarjeta titulo="Duración de la sesión" icono="fa-regular fa-hourglass-half">
                <div class="duracion">
                    <div class="duracion__rapidas" role="group" aria-label="Duraciones habituales">
                        @foreach ([30, 45, 50, 60] as $minutos)
                            <button type="button" @class(['duracion__rapida', 'duracion__rapida--activa' => $duracion === $minutos])
                                    data-duracion-rapida="{{ $minutos }}">
                                <span class="duracion__numero">{{ $minutos }}</span> min
                            </button>
                        @endforeach
                    </div>
                    <x-panel.campo name="duracion_minutos" type="number" etiqueta="Otra duración (minutos)"
                        :valor="$duracion" min="10" max="240" step="1" data-campo-duracion />
                </div>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Descanso entre sesiones" icono="fa-solid fa-mug-hot">
                <div class="descanso">
                    <x-panel.toggle name="descanso_activo" etiqueta="Dejar un descanso entre citas"
                        descripcion="Ese tiempo se suma a cada hueco y no se podrá reservar."
                        :marcado="$descansoActivo" data-campo-descanso-activo />
                    <div class="descanso__minutos" data-bloque-descanso @unless ($descansoActivo) hidden @endunless>
                        <x-panel.campo name="descanso_minutos" type="number" etiqueta="Minutos de descanso"
                            :valor="$descansoMinutos" min="1" max="120" step="1" data-campo-descanso />
                    </div>
                </div>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Franja horaria" icono="fa-regular fa-clock">
                <div class="franja">
                    <x-panel.campo name="hora_inicio" type="time" etiqueta="Hora de entrada" :valor="$horaInicio" data-campo-inicio />
                    <x-panel.campo name="hora_fin" type="time" etiqueta="Hora de salida máxima" :valor="$horaFin" data-campo-fin
                        ayuda="Ninguna sesión terminará después de esta hora." />
                </div>
            </x-panel.tarjeta>
        </div>

        <x-panel.aviso tipo="info" icono="fa-solid fa-wand-magic-sparkles" class="disponibilidad__resumen">
            <span data-resumen-ritmo>Tus citas {{ $modalidad }} durarán {{ $duracion }} minutos.</span>
        </x-panel.aviso>

        <x-panel.aviso tipo="atencion" titulo="Has cambiado el ritmo de tus sesiones" data-aviso-ritmo hidden class="disponibilidad__resumen">
            La rejilla se ha recalculado con los nuevos huecos. Revisa y marca los que quieras antes de guardar:
            las horas que ya no encajan se han desmarcado.
        </x-panel.aviso>

        <x-panel.tarjeta titulo="Horario semanal" icono="fa-regular fa-calendar-days"
            subtitulo="Pulsa en una casilla para marcarla o desmarcarla. Con el ratón puedes arrastrar para marcar varias.">
            <x-slot:acciones>
                <span class="disponibilidad__contador" data-contador aria-live="polite">{{ $totalMarcados }} huecos marcados</span>
            </x-slot:acciones>

            <div class="rejilla-herramientas" role="group" aria-label="Acciones rápidas de la rejilla">
                <x-panel.boton variante="fantasma" tamano="pequeno" icono="fa-regular fa-copy" data-accion-rejilla="copiar-lunes">
                    Copiar el lunes al resto de días
                </x-panel.boton>
                <x-panel.boton variante="fantasma" tamano="pequeno" icono="fa-solid fa-check-double" data-accion-rejilla="todo">
                    Marcar todo
                </x-panel.boton>
                <x-panel.boton variante="fantasma" tamano="pequeno" icono="fa-solid fa-eraser" data-accion-rejilla="limpiar">
                    Limpiar semana
                </x-panel.boton>
            </div>

            @error('slots')<p class="campo__error">{{ $message }}</p>@enderror

            <div class="rejilla-contenedor">
                <table class="rejilla" data-rejilla>
                    <caption class="solo-lectores">Huecos disponibles de la semana, modalidad {{ $modalidad }}</caption>
                    <thead>
                        <tr>
                            <th scope="col" class="rejilla__esquina"><span class="solo-lectores">Hora</span></th>
                            @foreach (DisponibilidadService::DIAS as $dia => $nombre)
                                <th scope="col">
                                    <button type="button" class="rejilla__dia" data-alternar-dia="{{ $dia }}"
                                            title="Marcar o desmarcar todo el {{ mb_strtolower($nombre) }}">
                                        <span class="rejilla__dia-corto">{{ DisponibilidadService::DIAS_CORTOS[$dia] }}</span>
                                        <span class="rejilla__dia-largo">{{ $nombre }}</span>
                                    </button>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody data-rejilla-cuerpo>
                        @forelse ($rejilla['horas'] as $hora)
                            <tr>
                                <th scope="row">
                                    <button type="button" class="rejilla__hora" data-alternar-hora="{{ $hora }}"
                                            title="Marcar o desmarcar las {{ $hora }} todos los días">{{ $hora }}</button>
                                </th>
                                @foreach (DisponibilidadService::DIAS as $dia => $nombre)
                                    <td>
                                        <label class="celda">
                                            <input type="checkbox" class="celda__entrada" name="slots[{{ $dia }}][]"
                                                   value="{{ $hora }}" data-dia="{{ $dia }}" data-hora="{{ $hora }}"
                                                   @checked(in_array($hora, $marcados[$dia] ?? [], true))>
                                            <span class="celda__marca" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                            <span class="solo-lectores">{{ $nombre }} a las {{ $hora }}</span>
                                        </label>
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="rejilla__vacia">
                                    Con esta franja horaria no cabe ninguna sesión. Amplía la hora de salida o reduce la duración.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-slot:pie>
                <div class="disponibilidad__pie">
                    <p class="disponibilidad__pista">
                        <i class="fa-regular fa-lightbulb" aria-hidden="true"></i>
                        Pulsa el nombre de un día o una hora para marcar la columna o la fila entera.
                    </p>
                    <x-panel.boton tipo="submit" icono="fa-solid fa-floppy-disk" data-boton-guardar>
                        Guardar disponibilidad {{ $modalidad }}
                    </x-panel.boton>
                </div>
            </x-slot:pie>
        </x-panel.tarjeta>

        <div class="barra-guardar" data-barra-guardar hidden role="region" aria-label="Cambios sin guardar">
            <p class="barra-guardar__texto">
                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                Tienes cambios sin guardar en tu disponibilidad {{ $modalidad }}.
            </p>
            <div class="barra-guardar__acciones">
                <x-panel.boton variante="fantasma" tamano="pequeno" :href="route('panel.disponibilidad', ['modalidad' => $modalidad])"
                    data-descartar-cambios>Descartar</x-panel.boton>
                <x-panel.boton tipo="submit" tamano="pequeno" icono="fa-solid fa-floppy-disk">Guardar</x-panel.boton>
            </div>
        </div>
    </form>

    <div class="vacaciones">
        @php
            $vueltaTexto = $vueltaVacaciones?->translatedFormat('l j \\d\\e F');
            $estadoVacaciones = \App\Http\Controllers\Panel\DisponibilidadController::textoEstadoVacaciones($modoVacaciones, $vueltaTexto);
        @endphp
        <x-panel.tarjeta titulo="Modo vacaciones" icono="fa-solid fa-plane-departure">
            <form method="POST" action="{{ route('panel.disponibilidad.modo-vacaciones') }}" class="modo-vacaciones"
                  data-formulario-modo-vacaciones novalidate>
                @csrf
                <x-panel.toggle name="activo" etiqueta="Estoy de vacaciones"
                    descripcion="Pausa las reservas mientras estás fuera. Las citas que ya tienes no se cancelan."
                    :marcado="$modoVacaciones" data-interruptor-modo-vacaciones />

                <div class="modo-vacaciones__vuelta">
                    <x-panel.campo name="hasta" type="date" etiqueta="Vuelvo a atender el día (opcional)"
                        :valor="$vueltaVacaciones?->toDateString()" :min="today()->addDay()->toDateString()"
                        data-campo-vuelta
                        ayuda="Desde ese día tus pacientes ya podrán reservar, aunque lo hagan mientras sigues fuera. Si lo dejas vacío, se pausan todas las reservas hasta que lo desactives." />
                </div>

                <noscript>
                    <x-panel.boton tipo="submit" tamano="pequeno" class="vacaciones__guardar">Guardar</x-panel.boton>
                </noscript>
            </form>
            <p class="vacaciones__estado" data-estado-modo-vacaciones>
                @if ($modoVacaciones)
                    <x-panel.badge tipo="aviso" icono="fa-solid fa-pause">{{ $estadoVacaciones }}</x-panel.badge>
                @else
                    <x-panel.badge tipo="exito" icono="fa-solid fa-play">{{ $estadoVacaciones }}</x-panel.badge>
                @endif
            </p>
        </x-panel.tarjeta>

        <x-panel.tarjeta titulo="Periodos de vacaciones" icono="fa-solid fa-umbrella-beach"
            subtitulo="Esos días quedarán bloqueados, sin necesidad de activar el modo vacaciones.">
            <form method="POST" action="{{ route('panel.disponibilidad.vacaciones.guardar') }}" class="periodo-nuevo" novalidate>
                @csrf
                <div class="periodo-nuevo__fechas">
                    <x-panel.campo name="fecha_inicio" type="date" etiqueta="Primer día" obligatorio />
                    <x-panel.campo name="fecha_fin" type="date" etiqueta="Último día" obligatorio
                        :min="today()->toDateString()" />
                </div>
                <x-panel.campo name="motivo" etiqueta="Nota (opcional)" placeholder="Vacaciones de verano" maxlength="120" />
                <x-panel.boton tipo="submit" variante="secundario" icono="fa-solid fa-plus">Añadir periodo</x-panel.boton>
            </form>

            @if ($periodos->isEmpty())
                <x-panel.estado-vacio icono="fa-solid fa-umbrella-beach" titulo="Sin vacaciones programadas"
                    texto="Cuando añadas un periodo, aparecerá aquí." class="estado-vacio--compacto" />
            @else
                <ul class="periodos">
                    @foreach ($periodos as $periodo)
                        @php
                            $enCurso = today()->between($periodo->fecha_inicio, $periodo->fecha_fin);
                            $dias = $periodo->fecha_inicio->diffInDays($periodo->fecha_fin) + 1;
                        @endphp
                        <li class="periodo">
                            <span class="periodo__icono"><i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i></span>
                            <span class="periodo__textos">
                                <span class="periodo__fechas">
                                    {{ $periodo->fecha_inicio->translatedFormat('j M Y') }} – {{ $periodo->fecha_fin->translatedFormat('j M Y') }}
                                </span>
                                <span class="periodo__detalle">
                                    {{ (int) $dias }} {{ (int) $dias === 1 ? 'día' : 'días' }}@if ($periodo->motivo) · {{ $periodo->motivo }}@endif
                                </span>
                            </span>
                            @if ($enCurso)
                                <x-panel.badge tipo="aviso">En curso</x-panel.badge>
                            @endif
                            <form method="POST" action="{{ route('panel.disponibilidad.vacaciones.eliminar', $periodo) }}"
                                  data-confirmar="¿Quieres borrar las vacaciones del {{ $periodo->fecha_inicio->translatedFormat('j \d\e F') }} al {{ $periodo->fecha_fin->translatedFormat('j \d\e F') }}? Esos días volverán a estar disponibles."
                                  data-confirmar-titulo="Borrar periodo de vacaciones">
                                @csrf
                                @method('DELETE')
                                <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                    aria-label="Borrar este periodo" />
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-panel.tarjeta>
    </div>
@endsection
