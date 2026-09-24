@extends('panel.layouts.app')

@section('titulo', $texto ? 'Resultados de «'.$texto.'»' : 'Buscador')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/buscador.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Buscador"
        :subtitulo="$texto
            ? $total.' '.\Illuminate\Support\Str::plural('resultado', $total).' para «'.$texto.'»'
            : 'Busca a la vez en pacientes, citas, anotaciones, artículos, preguntas y servicios.'" />

    <form method="GET" action="{{ route('panel.buscar') }}" class="busqueda" role="search">
        <div class="busqueda__campo">
            <i class="busqueda__icono fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <label class="solo-lectores" for="busqueda-general">Qué quieres encontrar</label>
            <input type="search" class="campo__control" id="busqueda-general" name="q" value="{{ $texto }}"
                   placeholder="Un nombre, un teléfono, una palabra…" maxlength="80" autocomplete="off" autofocus>
        </div>

        <x-panel.boton tipo="submit" icono="fa-solid fa-magnifying-glass">Buscar</x-panel.boton>
    </form>

    @if (! $texto)
        <x-panel.tarjeta class="busqueda__sugerencias">
            <h2 class="busqueda__titulo">Con esto puedes empezar</h2>
            <ul class="sugerencias">
                <li><i class="fa-regular fa-user" aria-hidden="true"></i> El <strong>nombre o el teléfono</strong> de un paciente, aunque lo escribas con espacios</li>
                <li><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> El <strong>motivo</strong> de una cita o una nota que escribiste en ella</li>
                <li><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Una palabra que recuerdes de una <strong>anotación de sesión</strong></li>
                <li><i class="fa-regular fa-newspaper" aria-hidden="true"></i> El título de un <strong>artículo</strong> del blog</li>
            </ul>
            <p class="busqueda__truco">
                <kbd>/</kbd> desde cualquier pantalla te lleva el cursor al buscador de arriba.
            </p>
        </x-panel.tarjeta>
    @elseif ($total === 0)
        <x-panel.estado-vacio icono="fa-solid fa-magnifying-glass" titulo="Sin coincidencias"
            texto="No hemos encontrado «{{ $texto }}». Prueba con menos palabras o con parte de un nombre." />
    @else
        @if (count($conteos) > 1)
            <nav class="filtros-tipo" aria-label="Filtrar por tipo">
                <a @class(['filtros-tipo__opcion', 'filtros-tipo__opcion--activa' => ! $tipo])
                   href="{{ route('panel.buscar', ['q' => $texto]) }}">
                    Todo <span class="filtros-tipo__cuenta">{{ array_sum($conteos) }}</span>
                </a>

                @foreach ($conteos as $clave => $cuenta)
                    <a @class(['filtros-tipo__opcion', 'filtros-tipo__opcion--activa' => $tipo === $clave])
                       href="{{ route('panel.buscar', ['q' => $texto, 'tipo' => $clave]) }}">
                        <i class="{{ $tipos[$clave]['icono'] }}" aria-hidden="true"></i>
                        {{ $tipos[$clave]['nombre'] }}
                        <span class="filtros-tipo__cuenta">{{ $cuenta }}</span>
                    </a>
                @endforeach
            </nav>
        @endif

        <div class="resultados">
            @foreach ($grupos as $clave => $resultados)
                <x-panel.tarjeta :titulo="$tipos[$clave]['nombre']" :icono="$tipos[$clave]['icono']"
                    :subtitulo="count($resultados).' '.\Illuminate\Support\Str::plural('resultado', count($resultados))">
                    <ul class="resultados__lista">
                        @foreach ($resultados as $resultado)
                            <li>
                                <a class="resultado" href="{{ $resultado['url'] }}">
                                    <span class="resultado__titulo">
                                        <x-panel.resaltado :texto="$resultado['titulo']" :busca="$texto" />
                                    </span>

                                    @if ($resultado['detalle'])
                                        <span class="resultado__detalle">
                                            <x-panel.resaltado :texto="$resultado['detalle']" :busca="$texto" />
                                        </span>
                                    @endif

                                    @if ($resultado['extra'])
                                        <span class="resultado__extra">
                                            <x-panel.resaltado :texto="$resultado['extra']" :busca="$texto" />
                                        </span>
                                    @endif

                                    <i class="resultado__flecha fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </x-panel.tarjeta>
            @endforeach
        </div>
    @endif
@endsection
