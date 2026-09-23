@extends('panel.layouts.app')

@section('titulo', 'Servicios')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/web.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/ordenable.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Servicios" subtitulo="Los tipos de terapia que ofreces, tal y como se verán en tu web.">
        <x-slot:acciones>
            <x-panel.boton :href="route('panel.web.servicios.crear')" icono="fa-solid fa-plus">Nuevo servicio</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <x-panel.tarjeta titulo="Tus servicios" icono="fa-solid fa-hand-holding-heart" sin-relleno
        subtitulo="Arrastra desde el asa o usa las flechas para cambiar el orden en que salen.">
        @if ($servicios->isEmpty())
            <x-panel.estado-vacio icono="fa-solid fa-hand-holding-heart" titulo="Todavía no tienes servicios"
                texto="Añade los tipos de terapia que ofreces: terapia individual, de pareja, infantil, online…">
                <x-panel.boton :href="route('panel.web.servicios.crear')" icono="fa-solid fa-plus">Añadir el primero</x-panel.boton>
            </x-panel.estado-vacio>
        @else
            <ol class="fichas" data-lista-ordenable data-url-orden="{{ route('panel.api.servicios.orden') }}">
                @foreach ($servicios as $servicio)
                    <li @class(['ficha', 'ficha--oculta' => ! $servicio->activo]) data-orden-id="{{ $servicio->id }}" draggable="true">
                        <span class="ficha__asa" aria-hidden="true" title="Arrastra para ordenar">
                            <i class="fa-solid fa-grip-vertical"></i>
                        </span>

                        @if ($servicio->imagen)
                            <img class="ficha__imagen" src="{{ \App\Support\Imagenes::url($servicio->imagen) }}"
                                 alt="{{ $servicio->titulo }}" loading="lazy">
                        @else
                            <span class="ficha__icono"><i class="{{ $servicio->icono }}" aria-hidden="true"></i></span>
                        @endif

                        <span class="ficha__textos">
                            <span class="ficha__titulo">{{ $servicio->titulo }}</span>
                            <span class="tabla__secundario ficha__detalle">
                                {{ $servicio->descripcion_corta ?: \Illuminate\Support\Str::limit(\App\Support\HtmlSeguro::texto($servicio->descripcion), 90) ?: 'Sin descripción' }}
                            </span>
                        </span>

                        @unless ($servicio->activo)
                            <x-panel.badge tipo="neutro" icono="fa-regular fa-eye-slash">Oculto</x-panel.badge>
                        @endunless

                        <span class="ficha__acciones">
                            <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-up" data-mover="arriba"
                                aria-label="Subir «{{ $servicio->titulo }}»" title="Subir" />
                            <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-down" data-mover="abajo"
                                aria-label="Bajar «{{ $servicio->titulo }}»" title="Bajar" />
                            <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.web.servicios.editar', $servicio)"
                                aria-label="Editar «{{ $servicio->titulo }}»" title="Editar" />
                            <form method="POST" action="{{ route('panel.web.servicios.eliminar', $servicio) }}"
                                  data-confirmar="¿Seguro que quieres eliminar el servicio «{{ $servicio->titulo }}»?"
                                  data-confirmar-titulo="Eliminar servicio" data-confirmar-boton="Sí, eliminar">
                                @csrf
                                @method('DELETE')
                                <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                    aria-label="Eliminar «{{ $servicio->titulo }}»" title="Eliminar" />
                            </form>
                        </span>
                    </li>
                @endforeach
            </ol>
        @endif
    </x-panel.tarjeta>
@endsection
