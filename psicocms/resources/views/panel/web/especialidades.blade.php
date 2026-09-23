@extends('panel.layouts.app')

@section('titulo', 'Especialidades')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/web.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/ordenable.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/web.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Especialidades"
        subtitulo="Los temas en los que trabajas: ansiedad, duelo, autoestima… Se muestran como una lista de etiquetas." />

    <div class="web__columnas">
        <x-panel.tarjeta titulo="Tus especialidades" icono="fa-solid fa-star" sin-relleno
            subtitulo="Arrastra desde el asa o usa las flechas para ordenarlas.">
            @if ($especialidades->isEmpty())
                <x-panel.estado-vacio icono="fa-solid fa-star" titulo="Todavía no tienes especialidades"
                    texto="Créalas con el formulario de al lado. Por ejemplo: «Ansiedad» o «Duelo»." />
            @else
                <ol class="fichas" data-lista-ordenable data-url-orden="{{ route('panel.api.especialidades.orden') }}">
                    @foreach ($especialidades as $especialidad)
                        <li @class([
                                'ficha',
                                'ficha--oculta' => ! $especialidad->activa,
                                'ficha--editando' => $editando?->id === $especialidad->id,
                            ]) data-orden-id="{{ $especialidad->id }}" draggable="true">
                            <span class="ficha__asa" aria-hidden="true" title="Arrastra para ordenar">
                                <i class="fa-solid fa-grip-vertical"></i>
                            </span>

                            <span class="ficha__icono"><i class="{{ $especialidad->icono }}" aria-hidden="true"></i></span>

                            <span class="ficha__textos">
                                <span class="ficha__titulo">{{ $especialidad->nombre }}</span>
                                @if ($especialidad->descripcion)
                                    <span class="tabla__secundario ficha__detalle">{{ $especialidad->descripcion }}</span>
                                @endif
                            </span>

                            @unless ($especialidad->activa)
                                <x-panel.badge tipo="neutro" icono="fa-regular fa-eye-slash">Oculta</x-panel.badge>
                            @endunless

                            <span class="ficha__acciones">
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-up" data-mover="arriba"
                                    aria-label="Subir «{{ $especialidad->nombre }}»" title="Subir" />
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-down" data-mover="abajo"
                                    aria-label="Bajar «{{ $especialidad->nombre }}»" title="Bajar" />
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen"
                                    :href="route('panel.web.especialidades', ['editar' => $especialidad->id])"
                                    aria-label="Editar «{{ $especialidad->nombre }}»" title="Editar" />
                                <form method="POST" action="{{ route('panel.web.especialidades.eliminar', $especialidad) }}"
                                      data-confirmar="¿Seguro que quieres eliminar la especialidad «{{ $especialidad->nombre }}»?"
                                      data-confirmar-titulo="Eliminar especialidad" data-confirmar-boton="Sí, eliminar">
                                    @csrf
                                    @method('DELETE')
                                    <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                        aria-label="Eliminar «{{ $especialidad->nombre }}»" title="Eliminar" />
                                </form>
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </x-panel.tarjeta>

        <x-panel.tarjeta :titulo="$editando ? 'Editar especialidad' : 'Nueva especialidad'"
            :icono="$editando ? 'fa-solid fa-pen' : 'fa-solid fa-plus'" class="web__lateral-pegajoso">
            <form method="POST" novalidate class="formulario__pila"
                  action="{{ $editando ? route('panel.web.especialidades.actualizar', $editando) : route('panel.web.especialidades.guardar') }}">
                @csrf
                @if ($editando)
                    @method('PUT')
                @endif

                <x-panel.campo name="nombre" etiqueta="Nombre" obligatorio :valor="$editando?->nombre" maxlength="190"
                    placeholder="Por ejemplo: Ansiedad y estrés" />

                <x-panel.campo name="descripcion" etiqueta="Descripción (opcional)" type="textarea" rows="3"
                    :valor="$editando?->descripcion" maxlength="500"
                    placeholder="Una frase sobre cómo ayudas en este tema." />

                <x-panel.selector-icono :valor="$editando?->icono ?? 'fa-solid fa-check'" />

                <x-panel.toggle name="activa" etiqueta="Mostrar en mi web" :marcado="(bool) ($editando?->activa ?? true)" />

                <div class="formulario__acciones">
                    @if ($editando)
                        <x-panel.boton variante="fantasma" :href="route('panel.web.especialidades')">Cancelar</x-panel.boton>
                    @endif
                    <x-panel.boton tipo="submit" icono="fa-solid fa-check">
                        {{ $editando ? 'Guardar cambios' : 'Crear especialidad' }}
                    </x-panel.boton>
                </div>
            </form>
        </x-panel.tarjeta>
    </div>
@endsection
