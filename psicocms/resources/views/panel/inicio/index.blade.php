@extends('panel.layouts.app')

@section('titulo', 'Inicio')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/inicio.css') }}">
@endpush

@php
    $hoy = \Illuminate\Support\Str::ucfirst(now()->translatedFormat('l, j \d\e F \d\e Y'));
@endphp

@section('contenido')
    <x-panel.cabecera-pagina :titulo="'¡Hola, '.auth()->user()->nombre.'!'"
        :subtitulo="$hoy.'. Aquí tienes el resumen de tu consulta.'" />

    @if ($avisos['sin_horarios'] || $avisos['periodo_en_curso'] || $avisos['email_sin_configurar'])
        <div class="inicio__avisos">
            @if ($avisos['sin_horarios'])
                <x-panel.aviso tipo="atencion" titulo="Aún no has marcado tus horarios">
                    Hasta que lo hagas, nadie podrá reservar cita desde tu web.
                    <a href="{{ route('panel.disponibilidad') }}">Configurar mi disponibilidad</a>
                </x-panel.aviso>
            @endif

            @if ($avisos['periodo_en_curso'])
                <x-panel.aviso tipo="info" icono="fa-solid fa-umbrella-beach" titulo="Estás de vacaciones">
                    Hasta el {{ $avisos['periodo_en_curso']->fecha_fin->translatedFormat('j \d\e F') }} no se aceptan reservas.
                    <a href="{{ route('panel.disponibilidad') }}">Ver mis vacaciones</a>
                </x-panel.aviso>
            @endif

            @if ($avisos['email_sin_configurar'])
                <x-panel.aviso tipo="info" icono="fa-regular fa-envelope" descartable>
                    Configura tu email para recibir un aviso cada vez que alguien reserve una cita.
                    <a href="{{ route('panel.config.email') }}">Configurar el email</a>
                </x-panel.aviso>
            @endif
        </div>
    @endif

    <div class="inicio__estadisticas">
        <x-panel.tarjeta-estadistica etiqueta="Citas de hoy" :valor="$estadisticas['citas_hoy']"
            icono="fa-regular fa-calendar-check" :href="route('panel.citas.index')"
            :detalle="$estadisticas['pendientes'] ? $estadisticas['pendientes'].' pendientes de confirmar' : null" />
        <x-panel.tarjeta-estadistica etiqueta="Pacientes activos" :valor="$estadisticas['pacientes_activos']"
            icono="fa-solid fa-user-group" color="salvia" :href="route('panel.pacientes.index')" />
        <x-panel.tarjeta-estadistica etiqueta="Artículos publicados" :valor="$estadisticas['articulos']"
            icono="fa-regular fa-newspaper" color="lavanda" :href="route('panel.blog.articulos')"
            :detalle="$estadisticas['borradores'] ? $estadisticas['borradores'].' en borrador' : null" />
        <x-panel.tarjeta-estadistica etiqueta="Citas este mes" :valor="$estadisticas['citas_mes']"
            icono="fa-solid fa-chart-simple" color="aviso" :href="route('panel.citas.index', ['cuando' => 'todas', 'desde' => today()->startOfMonth()->toDateString(), 'hasta' => today()->endOfMonth()->toDateString()])" />
    </div>

    <div class="inicio__rejilla">
        <x-panel.tarjeta titulo="Citas de hoy" icono="fa-regular fa-clock" sin-relleno class="inicio__citas">
            <x-slot:acciones>
                <x-panel.boton variante="texto" :href="route('panel.citas.index')">Ver todas</x-panel.boton>
            </x-slot:acciones>

            @if ($citasHoy->isEmpty())
                <x-panel.estado-vacio icono="fa-regular fa-calendar" titulo="Hoy no tienes citas"
                    texto="Disfruta del día. Si necesitas apuntar una cita, puedes hacerlo ahora.">
                    <x-panel.boton :href="route('panel.citas.crear')" icono="fa-solid fa-plus">Nueva cita</x-panel.boton>
                </x-panel.estado-vacio>
            @else
                <x-panel.tabla descripcion="Citas de hoy">
                    <x-slot:cabecera>
                        <th scope="col">Hora</th>
                        <th scope="col">Paciente</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="tabla__celda-acciones"><span class="solo-lectores">Acciones</span></th>
                    </x-slot:cabecera>

                    @foreach ($citasHoy as $cita)
                        <tr @class(['inicio__cita-pasada' => $cita->fin <= now()->format('H:i')])>
                            <td>
                                <strong>{{ $cita->inicio }}</strong>
                                <span class="tabla__secundario">hasta {{ $cita->fin }}</span>
                            </td>
                            <td>
                                <span class="tabla__persona">
                                    <span class="avatar">{{ $cita->paciente?->iniciales }}</span>
                                    {{ $cita->paciente?->nombre_completo }}
                                </span>
                            </td>
                            <td><x-panel.badge-modalidad :modalidad="$cita->modalidad" /></td>
                            <td><x-panel.badge-estado :estado="$cita->estado" /></td>
                            <td class="tabla__celda-acciones">
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-chevron-right"
                                    :href="route('panel.citas.ver', $cita)" aria-label="Ver la cita de {{ $cita->paciente?->nombre_completo }}" />
                            </td>
                        </tr>
                    @endforeach
                </x-panel.tabla>
            @endif
        </x-panel.tarjeta>

        <div class="inicio__lateral">
            <x-panel.boton :href="route('panel.citas.crear')" icono="fa-solid fa-plus" tamano="grande" bloque>
                Nueva cita
            </x-panel.boton>

            <x-panel.tarjeta titulo="Disponibilidad semanal" icono="fa-regular fa-calendar-days">
                <x-slot:acciones>
                    <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.disponibilidad')"
                        aria-label="Editar mi disponibilidad" title="Editar mi disponibilidad" />
                </x-slot:acciones>

                <ul class="semana">
                    @foreach ($resumenSemanal as $dia)
                        <li class="semana__dia">
                            <span class="semana__nombre">{{ $dia['dia'] }}</span>
                            <span class="semana__franjas">
                                @if (! $dia['online'] && ! $dia['presencial'])
                                    <span class="semana__libre">No disponible</span>
                                @endif
                                @if ($dia['online'])
                                    <span class="semana__franja semana__franja--online" title="Online">
                                        <i class="fa-solid fa-video" aria-hidden="true"></i>
                                        <span class="solo-lectores">Online:</span> {{ $dia['online'] }}
                                    </span>
                                @endif
                                @if ($dia['presencial'])
                                    <span class="semana__franja semana__franja--presencial" title="Presencial">
                                        <i class="fa-solid fa-couch" aria-hidden="true"></i>
                                        <span class="solo-lectores">Presencial:</span> {{ $dia['presencial'] }}
                                    </span>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </x-panel.tarjeta>
        </div>
    </div>
@endsection
