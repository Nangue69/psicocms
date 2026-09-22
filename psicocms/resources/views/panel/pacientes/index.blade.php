@extends('panel.layouts.app')

@section('titulo', 'Pacientes')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/pacientes.css') }}">
@endpush

@php
    use App\Models\Cita;
    use App\Models\Paciente;
    use App\Support\Telefono;

    $opcionesEstado = collect(Paciente::ESTADOS)->map(fn ($e) => $e['texto'])->all();
    $opcionesModalidad = collect(Cita::MODALIDADES)->map(fn ($m) => $m['texto'])->all();
    $hayFiltros = collect($filtros)->except('eliminados')->filter()->isNotEmpty();
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Pacientes" subtitulo="Las personas a las que atiendes, con sus datos y su historial de citas.">
        <x-slot:acciones>
            <x-panel.boton :href="route('panel.pacientes.crear')" icono="fa-solid fa-user-plus">Nuevo paciente</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <div class="pacientes__estadisticas">
        <x-panel.tarjeta-estadistica etiqueta="Total de pacientes" :valor="$estadisticas['total']" icono="fa-solid fa-user-group"
            :href="route('panel.pacientes.index')" />
        <x-panel.tarjeta-estadistica etiqueta="Con cita este mes" :valor="$estadisticas['activos']" icono="fa-solid fa-chart-line" color="salvia" />
        <x-panel.tarjeta-estadistica etiqueta="Consultas de hoy" :valor="$estadisticas['hoy']" icono="fa-regular fa-clock" color="lavanda"
            :href="route('panel.citas.index', ['cuando' => 'todas', 'desde' => today()->toDateString(), 'hasta' => today()->toDateString()])" />
    </div>

    <x-panel.tarjeta sin-relleno>
        <div class="pacientes__barra">
            @if ($estadisticas['eliminados'] > 0)
                <nav class="segmentos" aria-label="Qué fichas ver">
                    <a href="{{ route('panel.pacientes.index') }}"
                       @class(['segmentos__opcion', 'segmentos__opcion--activa' => ! $filtros['eliminados']])>Activas</a>
                    <a href="{{ route('panel.pacientes.index', ['eliminados' => 1]) }}"
                       @class(['segmentos__opcion', 'segmentos__opcion--activa' => $filtros['eliminados']])>
                        Eliminadas ({{ $estadisticas['eliminados'] }})
                    </a>
                </nav>
            @endif

            <x-panel.filtros :limpiar="route('panel.pacientes.index', $filtros['eliminados'] ? ['eliminados' => 1] : [])">
                @if ($filtros['eliminados'])
                    <input type="hidden" name="eliminados" value="1">
                @endif
                <x-panel.campo name="q" :valor="$filtros['q']" icono="fa-solid fa-magnifying-glass"
                    placeholder="Nombre, teléfono o email…" aria-label="Buscar pacientes" />
                <x-panel.select name="estado" :opciones="$opcionesEstado" :seleccionado="$filtros['estado']"
                    vacio="Todos los estados" aria-label="Estado" />
                <x-panel.select name="modalidad" :opciones="$opcionesModalidad" :seleccionado="$filtros['modalidad']"
                    vacio="Todas las modalidades" aria-label="Modalidad" />
            </x-panel.filtros>
        </div>

        @if ($pacientes->isEmpty())
            @if ($filtros['eliminados'])
                <x-panel.estado-vacio icono="fa-regular fa-trash-can" titulo="No hay fichas eliminadas"
                    texto="Cuando elimines la ficha de un paciente aparecerá aquí por si quieres recuperarla.">
                    <x-panel.boton variante="fantasma" :href="route('panel.pacientes.index')">Ver pacientes activos</x-panel.boton>
                </x-panel.estado-vacio>
            @elseif ($hayFiltros)
                <x-panel.estado-vacio icono="fa-solid fa-magnifying-glass" titulo="No hay pacientes con esos filtros"
                    texto="Prueba a quitar algún filtro o a buscar con otras palabras.">
                    <x-panel.boton variante="fantasma" :href="route('panel.pacientes.index')">Quitar filtros</x-panel.boton>
                </x-panel.estado-vacio>
            @else
                <x-panel.estado-vacio icono="fa-solid fa-user-group" titulo="Todavía no tienes pacientes"
                    texto="Cuando alguien reserve desde tu web, su ficha se creará sola. También puedes añadir a mano a quien ya atiendes.">
                    <x-panel.boton :href="route('panel.pacientes.crear')" icono="fa-solid fa-user-plus">Añadir un paciente</x-panel.boton>
                </x-panel.estado-vacio>
            @endif
        @else
            <x-panel.tabla descripcion="Listado de pacientes">
                <x-slot:cabecera>
                    <th scope="col">Paciente</th>
                    <th scope="col">Última cita</th>
                    <th scope="col">Próxima cita</th>
                    <th scope="col">Modalidad</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="tabla__celda-acciones">Acciones</th>
                </x-slot:cabecera>

                @foreach ($pacientes as $paciente)
                    <tr>
                        <td>
                            <a class="paciente-fila" href="{{ route('panel.pacientes.ver', $paciente) }}">
                                <span class="avatar">{{ $paciente->iniciales }}</span>
                                <span class="paciente-fila__textos">
                                    <span class="paciente-fila__nombre">{{ $paciente->nombre_completo }}</span>
                                    <span class="tabla__secundario">
                                        {{ $paciente->motivo_principal ? \Illuminate\Support\Str::limit($paciente->motivo_principal, 48) : Telefono::formatear($paciente->telefono) }}
                                    </span>
                                </span>
                            </a>
                        </td>
                        <td>
                            @if ($paciente->ultimaCita)
                                {{ $paciente->ultimaCita->fecha->translatedFormat('j M Y') }}
                            @else
                                <span class="tabla__secundario">Sin citas</span>
                            @endif
                        </td>
                        <td>
                            @if ($paciente->proximaCita)
                                <a class="pacientes__proxima" href="{{ route('panel.citas.ver', $paciente->proximaCita) }}">
                                    <strong>{{ $paciente->proximaCita->fecha->translatedFormat('j M Y') }}</strong>
                                    <span class="tabla__secundario">{{ $paciente->proximaCita->inicio }}</span>
                                </a>
                            @else
                                <span class="tabla__secundario">Sin programar</span>
                            @endif
                        </td>
                        <td>
                            @if ($paciente->modalidad_habitual)
                                <x-panel.badge-modalidad :modalidad="$paciente->modalidad_habitual" />
                            @else
                                <span class="tabla__secundario">—</span>
                            @endif
                        </td>
                        <td>
                            @php $estado = Paciente::ESTADOS[$paciente->estado]; @endphp
                            <x-panel.badge :tipo="$estado['badge']" :icono="$estado['icono']">{{ $estado['texto'] }}</x-panel.badge>
                        </td>
                        <td class="tabla__celda-acciones">
                            <span class="tabla__acciones">
                                @if ($filtros['eliminados'])
                                    <form method="POST" action="{{ route('panel.pacientes.restaurar', $paciente->id) }}">
                                        @csrf
                                        <x-panel.boton tipo="submit" variante="texto" tamano="pequeno" icono="fa-solid fa-rotate-left">
                                            Recuperar
                                        </x-panel.boton>
                                    </form>
                                @else
                                    <x-panel.boton variante="texto" solo-icono icono="fa-regular fa-eye" :href="route('panel.pacientes.ver', $paciente)"
                                        aria-label="Ver la ficha de {{ $paciente->nombre_completo }}" title="Ver ficha" />
                                    <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.pacientes.editar', $paciente)"
                                        aria-label="Editar a {{ $paciente->nombre_completo }}" title="Editar" />
                                    <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-calendar-plus"
                                        :href="route('panel.citas.crear', ['paciente' => $paciente->id])"
                                        aria-label="Dar cita a {{ $paciente->nombre_completo }}" title="Dar cita" />
                                @endif
                            </span>
                        </td>
                    </tr>
                @endforeach
            </x-panel.tabla>
        @endif

        @if ($pacientes->total() > 0)
            <x-slot:pie>
                <x-panel.paginacion :paginador="$pacientes" elemento="pacientes" />
            </x-slot:pie>
        @endif
    </x-panel.tarjeta>
@endsection
