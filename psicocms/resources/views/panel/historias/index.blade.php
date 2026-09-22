@extends('panel.layouts.app')

@section('titulo', 'Historias clínicas')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/historias.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/pacientes.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Historias clínicas"
        subtitulo="El seguimiento de cada paciente, sesión a sesión. Solo se ve desde tu panel.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.pacientes.index')" icono="fa-solid fa-user-group">
                Ver pacientes
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <div class="pacientes__estadisticas">
        <x-panel.tarjeta-estadistica etiqueta="Pacientes con historia" :valor="$totales['pacientes']" icono="fa-solid fa-notes-medical" />
        <x-panel.tarjeta-estadistica etiqueta="Anotaciones guardadas" :valor="$totales['sesiones']" icono="fa-regular fa-pen-to-square" color="salvia" />
        <x-panel.tarjeta-estadistica etiqueta="Anotaciones este mes" :valor="$totales['mes']" icono="fa-regular fa-calendar-check" color="lavanda" />
    </div>

    <x-panel.tarjeta sin-relleno>
        <div class="pacientes__barra">
            <x-panel.filtros :limpiar="route('panel.historias.index')">
                <x-panel.campo name="q" :valor="$q" icono="fa-solid fa-magnifying-glass"
                    placeholder="Buscar por paciente o teléfono…" aria-label="Buscar pacientes con historia" />
            </x-panel.filtros>
        </div>

        @if ($pacientes->isEmpty())
            @if ($q)
                <x-panel.estado-vacio icono="fa-solid fa-magnifying-glass" titulo="No hay historias con esa búsqueda"
                    texto="Prueba con otro nombre o con el teléfono del paciente.">
                    <x-panel.boton variante="fantasma" :href="route('panel.historias.index')">Quitar la búsqueda</x-panel.boton>
                </x-panel.estado-vacio>
            @else
                <x-panel.estado-vacio icono="fa-solid fa-notes-medical" titulo="Todavía no has anotado ninguna sesión"
                    texto="Entra en la ficha de un paciente, abre su historia clínica y escribe lo trabajado después de cada sesión.">
                    <x-panel.boton :href="route('panel.pacientes.index')" icono="fa-solid fa-user-group">Ir a mis pacientes</x-panel.boton>
                </x-panel.estado-vacio>
            @endif
        @else
            <x-panel.tabla descripcion="Pacientes con historia clínica">
                <x-slot:cabecera>
                    <th scope="col">Paciente</th>
                    <th scope="col">Anotaciones</th>
                    <th scope="col">Última sesión anotada</th>
                    <th scope="col" class="tabla__celda-acciones">Acciones</th>
                </x-slot:cabecera>

                @foreach ($pacientes as $paciente)
                    <tr>
                        <td>
                            <a class="paciente-fila" href="{{ route('panel.pacientes.historia', $paciente) }}">
                                <span class="avatar">{{ $paciente->iniciales }}</span>
                                <span class="paciente-fila__textos">
                                    <span class="paciente-fila__nombre">{{ $paciente->nombre_completo }}</span>
                                    <span class="tabla__secundario">{{ \App\Support\Telefono::formatear($paciente->telefono) }}</span>
                                </span>
                            </a>
                        </td>
                        <td>{{ $paciente->sesiones_count }}</td>
                        <td>
                            @if ($paciente->ultimaSesion)
                                {{ $paciente->ultimaSesion->fecha->translatedFormat('j \d\e F \d\e Y') }}
                            @else
                                <span class="tabla__secundario">—</span>
                            @endif
                        </td>
                        <td class="tabla__celda-acciones">
                            <span class="tabla__acciones">
                                <x-panel.boton variante="texto" tamano="pequeno" icono="fa-solid fa-notes-medical"
                                    :href="route('panel.pacientes.historia', $paciente)">Ver historia</x-panel.boton>
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-plus"
                                    :href="route('panel.historias.crear', $paciente)"
                                    aria-label="Anotar una sesión de {{ $paciente->nombre_completo }}" title="Anotar sesión" />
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
