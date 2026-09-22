@extends('panel.layouts.app')

@section('titulo', 'Citas')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/citas.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/citas-listado.js') }}" defer></script>
@endpush

@php
    use App\Models\Cita;

    $opcionesEstado = collect(Cita::ESTADOS)->map(fn ($e) => $e['texto'])->all();
    $opcionesModalidad = collect(Cita::MODALIDADES)->map(fn ($m) => $m['texto'])->all();
    $hayFiltros = collect($filtros)->except('cuando')->filter()->isNotEmpty();
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Citas" subtitulo="Todas tus citas, las de tu web y las que apuntas tú.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.citas.calendario')" icono="fa-regular fa-calendar-days">
                Ver calendario
            </x-panel.boton>
            <x-panel.boton :href="route('panel.citas.crear')" icono="fa-solid fa-plus">Nueva cita</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <div class="citas__estadisticas">
        <x-panel.tarjeta-estadistica etiqueta="Hoy" :valor="$estadisticas['hoy']" icono="fa-regular fa-calendar-check"
            :href="route('panel.citas.index', ['cuando' => 'todas', 'desde' => today()->toDateString(), 'hasta' => today()->toDateString()])" />
        <x-panel.tarjeta-estadistica etiqueta="Esta semana" :valor="$estadisticas['semana']" icono="fa-solid fa-calendar-week" color="salvia"
            :href="route('panel.citas.index', ['cuando' => 'todas', 'desde' => today()->startOfWeek()->toDateString(), 'hasta' => today()->endOfWeek()->toDateString()])" />
        <x-panel.tarjeta-estadistica etiqueta="Pendientes de confirmar" :valor="$estadisticas['pendientes']" icono="fa-regular fa-hourglass-half" color="aviso"
            :href="route('panel.citas.index', ['estado' => 'pendiente'])" />
    </div>

    <x-panel.tarjeta sin-relleno>
        <div class="citas__barra">
            <nav class="segmentos" aria-label="Qué citas ver">
                @foreach (['proximas' => 'Próximas', 'pasadas' => 'Pasadas', 'todas' => 'Todas'] as $clave => $texto)
                    <a href="{{ route('panel.citas.index', array_merge(request()->except('page'), ['cuando' => $clave])) }}"
                       @class(['segmentos__opcion', 'segmentos__opcion--activa' => $filtros['cuando'] === $clave])
                       @if ($filtros['cuando'] === $clave) aria-current="page" @endif>{{ $texto }}</a>
                @endforeach
            </nav>

            <x-panel.filtros :limpiar="route('panel.citas.index', ['cuando' => $filtros['cuando']])">
                <input type="hidden" name="cuando" value="{{ $filtros['cuando'] }}">
                <x-panel.campo name="q" :valor="$filtros['q']" icono="fa-solid fa-magnifying-glass"
                    placeholder="Nombre o teléfono…" aria-label="Buscar por nombre o teléfono" />
                <x-panel.campo name="desde" type="date" :valor="$filtros['desde']" aria-label="Desde el día" title="Desde" />
                <x-panel.campo name="hasta" type="date" :valor="$filtros['hasta']" aria-label="Hasta el día" title="Hasta" />
                <x-panel.select name="modalidad" :opciones="$opcionesModalidad" :seleccionado="$filtros['modalidad']"
                    vacio="Todas las modalidades" aria-label="Modalidad" />
                <x-panel.select name="estado" :opciones="$opcionesEstado" :seleccionado="$filtros['estado']"
                    vacio="Todos los estados" aria-label="Estado" />
            </x-panel.filtros>
        </div>

        @if ($citas->isEmpty())
            @if ($hayFiltros)
                <x-panel.estado-vacio icono="fa-solid fa-magnifying-glass" titulo="No hay citas con esos filtros"
                    texto="Prueba a quitar algún filtro o a buscar con otras palabras.">
                    <x-panel.boton variante="fantasma" :href="route('panel.citas.index', ['cuando' => $filtros['cuando']])">Quitar filtros</x-panel.boton>
                </x-panel.estado-vacio>
            @elseif ($filtros['cuando'] === 'pasadas')
                <x-panel.estado-vacio icono="fa-solid fa-clock-rotate-left" titulo="Todavía no hay citas pasadas"
                    texto="Aquí irán quedando las citas que ya hayan tenido lugar." />
            @else
                <x-panel.estado-vacio icono="fa-regular fa-calendar" titulo="No tienes citas próximas"
                    texto="Cuando alguien reserve desde tu web, o cuando apuntes una cita a mano, aparecerá aquí.">
                    <x-panel.boton :href="route('panel.citas.crear')" icono="fa-solid fa-plus">Apuntar una cita</x-panel.boton>
                </x-panel.estado-vacio>
            @endif
        @else
            <x-panel.tabla descripcion="Listado de citas">
                <x-slot:cabecera>
                    <th scope="col">Fecha y hora</th>
                    <th scope="col">Paciente</th>
                    <th scope="col">Modalidad</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="tabla__celda-acciones">Acciones</th>
                </x-slot:cabecera>

                @foreach ($citas as $cita)
                    <tr @class(['citas__fila--cancelada' => $cita->estado === 'cancelada'])>
                        <td>
                            <a class="citas__fecha" href="{{ route('panel.citas.ver', $cita) }}">
                                <span class="citas__dia">
                                    {{ $cita->fecha->isToday() ? 'Hoy' : ($cita->fecha->isTomorrow() ? 'Mañana' : ucfirst($cita->fecha->translatedFormat('D j M'))) }}
                                </span>
                                <span class="tabla__secundario">{{ $cita->inicio }} – {{ $cita->fin }}</span>
                            </a>
                        </td>
                        <td>
                            <span class="tabla__persona">
                                <span class="avatar">{{ $cita->paciente?->iniciales }}</span>
                                <span>
                                    {{ $cita->paciente?->nombre_completo }}
                                    <span class="tabla__secundario">{{ \App\Support\Telefono::formatear($cita->paciente?->telefono) }}</span>
                                </span>
                            </span>
                        </td>
                        <td><x-panel.badge-modalidad :modalidad="$cita->modalidad" /></td>
                        <td>
                            <label class="solo-lectores" for="estado-{{ $cita->id }}">Estado de la cita de {{ $cita->paciente?->nombre_completo }}</label>
                            <select id="estado-{{ $cita->id }}" class="selector-estado selector-estado--{{ $cita->estado }}"
                                    data-cambiar-estado="{{ route('panel.citas.estado', $cita) }}" data-estado-actual="{{ $cita->estado }}">
                                @foreach ($opcionesEstado as $valor => $texto)
                                    <option value="{{ $valor }}" @selected($cita->estado === $valor)>{{ $texto }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="tabla__celda-acciones">
                            <span class="tabla__acciones">
                                <x-panel.boton variante="texto" solo-icono icono="fa-regular fa-eye" :href="route('panel.citas.ver', $cita)"
                                    aria-label="Ver la cita" title="Ver" />
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.citas.editar', $cita)"
                                    aria-label="Editar la cita" title="Editar" />
                                <form method="POST" action="{{ route('panel.citas.eliminar', $cita) }}"
                                      data-confirmar="¿Seguro que quieres eliminar la cita de {{ $cita->descripcion }}?"
                                      data-confirmar-titulo="Eliminar cita" data-confirmar-boton="Sí, eliminar">
                                    @csrf
                                    @method('DELETE')
                                    <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                        aria-label="Eliminar la cita" title="Eliminar" />
                                </form>
                            </span>
                        </td>
                    </tr>
                @endforeach
            </x-panel.tabla>
        @endif

        @if ($citas->total() > 0)
            <x-slot:pie>
                <x-panel.paginacion :paginador="$citas" elemento="citas" />
            </x-slot:pie>
        @endif
    </x-panel.tarjeta>
@endsection
