@extends('panel.layouts.app')

@section('titulo', 'Secciones activas')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/secciones.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Secciones activas"
        subtitulo="Enciende solo las partes de tu web que quieras enseñar. Lo que apagues deja de verse, pero no se borra.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" href="{{ route('panel.web.temas') }}" icono="fa-regular fa-eye">
                Ver cómo queda
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <form method="POST" action="{{ route('panel.config.secciones.guardar') }}" class="secciones">
        @csrf
        @method('PUT')

        @foreach ($grupos as $grupo => $secciones)
            <x-panel.tarjeta :titulo="$grupo" class="secciones__grupo">
                <ul class="secciones__lista">
                    @foreach ($secciones as $clave => $seccion)
                        <li class="seccion">
                            <span class="seccion__icono" aria-hidden="true">
                                <i class="{{ $seccion['icono'] }}"></i>
                            </span>

                            <div class="seccion__textos">
                                <x-panel.toggle :name="'secciones['.$clave.']'" :etiqueta="$seccion['nombre']"
                                    :descripcion="$seccion['descripcion']" :marcado="$activas[$clave]" />

                                @if ($seccion['consecuencia'])
                                    <p class="seccion__consecuencia">
                                        <i class="fa-regular fa-lightbulb" aria-hidden="true"></i>
                                        {{ $seccion['consecuencia'] }}
                                    </p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-panel.tarjeta>
        @endforeach

        <div class="secciones__acciones">
            <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar cambios</x-panel.boton>
        </div>
    </form>
@endsection
