@extends('panel.layouts.app')

@section('titulo', 'Planes y precios')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/web.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/ordenable.js') }}" defer></script>
@endpush

@php
    use App\Models\Cita;

    $totales = $planes->flatten()->count();
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Planes y precios" subtitulo="Tus tarifas, agrupadas por modalidad.">
        <x-slot:acciones>
            <x-panel.boton :href="route('panel.web.planes.crear')" icono="fa-solid fa-plus">Nuevo plan</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @if ($totales === 0)
        <x-panel.tarjeta>
            <x-panel.estado-vacio icono="fa-solid fa-euro-sign" titulo="Todavía no tienes planes"
                texto="Crea al menos uno por modalidad para que tus pacientes sepan cuánto cuesta una sesión.">
                <x-panel.boton :href="route('panel.web.planes.crear')" icono="fa-solid fa-plus">Crear el primero</x-panel.boton>
            </x-panel.estado-vacio>
        </x-panel.tarjeta>
    @else
        @foreach (Cita::MODALIDADES as $modalidad => $datos)
            <x-panel.tarjeta :titulo="'Planes '.$datos['texto'].'s'" :icono="$datos['icono']" sin-relleno class="planes__grupo">
                @if (($planes[$modalidad] ?? collect())->isEmpty())
                    <x-panel.estado-vacio icono="fa-solid fa-euro-sign"
                        :titulo="'Sin planes '.mb_strtolower($datos['texto']).'s'"
                        texto="Puedes añadir uno cuando quieras." />
                @else
                    <ol class="fichas" data-lista-ordenable data-url-orden="{{ route('panel.api.planes.orden') }}">
                        @foreach ($planes[$modalidad] as $plan)
                            <li @class(['ficha', 'ficha--oculta' => ! $plan->activo]) data-orden-id="{{ $plan->id }}" draggable="true">
                                <span class="ficha__asa" aria-hidden="true" title="Arrastra para ordenar">
                                    <i class="fa-solid fa-grip-vertical"></i>
                                </span>

                                <span class="ficha__icono"><i class="{{ $plan->icono }}" aria-hidden="true"></i></span>

                                <span class="ficha__textos">
                                    <span class="ficha__titulo">
                                        {{ $plan->nombre }}
                                        @if ($plan->destacado)
                                            <x-panel.badge tipo="lavanda" icono="fa-solid fa-star">Destacado</x-panel.badge>
                                        @endif
                                    </span>
                                    <span class="tabla__secundario ficha__detalle">
                                        {{ count($plan->caracteristicas ?? []) }} ventajas ·
                                        {{ $plan->activo ? 'visible en tu web' : 'oculto' }}
                                    </span>
                                </span>

                                <span class="plan__precio">
                                    {{ rtrim(rtrim(number_format((float) $plan->precio, 2, ',', '.'), '0'), ',') }} €
                                    <small>/ {{ $plan->periodo }}</small>
                                </span>

                                <span class="ficha__acciones">
                                    <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-up" data-mover="arriba"
                                        aria-label="Subir «{{ $plan->nombre }}»" title="Subir" />
                                    <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-down" data-mover="abajo"
                                        aria-label="Bajar «{{ $plan->nombre }}»" title="Bajar" />
                                    <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.web.planes.editar', $plan)"
                                        aria-label="Editar «{{ $plan->nombre }}»" title="Editar" />
                                    <form method="POST" action="{{ route('panel.web.planes.eliminar', $plan) }}"
                                          data-confirmar="¿Seguro que quieres eliminar el plan «{{ $plan->nombre }}»?"
                                          data-confirmar-titulo="Eliminar plan" data-confirmar-boton="Sí, eliminar">
                                        @csrf
                                        @method('DELETE')
                                        <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                            aria-label="Eliminar «{{ $plan->nombre }}»" title="Eliminar" />
                                    </form>
                                </span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </x-panel.tarjeta>
        @endforeach
    @endif
@endsection
