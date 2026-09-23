@extends('panel.layouts.app')

@section('titulo', 'Categorías del blog')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/blog.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/ordenable.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/blog-categorias.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Categorías del blog" subtitulo="Agrupa tus artículos por temas para que los pacientes encuentren lo que buscan.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.blog.articulos')" icono="fa-solid fa-arrow-left">Volver a los artículos</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @error('mover_a')
        <x-panel.aviso tipo="error" class="categorias__aviso">No se ha eliminado la categoría: {{ $message }}</x-panel.aviso>
    @enderror

    <div class="categorias">
        <x-panel.tarjeta titulo="Tus categorías" icono="fa-solid fa-tags" sin-relleno
            subtitulo="Arrastra desde el asa o usa las flechas para cambiar el orden en que salen en tu web.">
            @if ($categorias->isEmpty())
                <x-panel.estado-vacio icono="fa-solid fa-tags" titulo="Todavía no tienes categorías"
                    texto="Crea la primera con el formulario de al lado. Por ejemplo: «Ansiedad y estrés»." />
            @else
                <ol class="categorias__lista" data-lista-ordenable data-url-orden="{{ route('panel.api.blog.categorias.orden') }}">
                    @foreach ($categorias as $categoria)
                        <li @class(['categoria', 'categoria--editando' => $editando?->id === $categoria->id])
                            data-orden-id="{{ $categoria->id }}" draggable="true">
                            <span class="categoria__asa" aria-hidden="true" title="Arrastra para ordenar">
                                <i class="fa-solid fa-grip-vertical"></i>
                            </span>
                            <span class="categoria__textos">
                                <span class="categoria__nombre">{{ $categoria->nombre }}</span>
                                <span class="tabla__secundario">/blog/categoria/{{ $categoria->slug }}</span>
                                @if ($categoria->descripcion)
                                    <span class="categoria__descripcion">{{ $categoria->descripcion }}</span>
                                @endif
                            </span>
                            <a class="categoria__total" href="{{ route('panel.blog.articulos', ['categoria' => $categoria->id]) }}"
                               title="Ver sus artículos">
                                {{ $categoria->articulos_count }} {{ $categoria->articulos_count === 1 ? 'artículo' : 'artículos' }}
                            </a>
                            <span class="categoria__acciones">
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-up" data-mover="arriba"
                                    aria-label="Subir «{{ $categoria->nombre }}»" title="Subir" />
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-down" data-mover="abajo"
                                    aria-label="Bajar «{{ $categoria->nombre }}»" title="Bajar" />
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen"
                                    :href="route('panel.blog.categorias', ['editar' => $categoria->id])"
                                    aria-label="Editar «{{ $categoria->nombre }}»" title="Editar" />
                                @if ($categoria->articulos_count > 0)
                                    <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                        data-borrar-categoria="{{ $categoria->id }}" data-nombre="{{ $categoria->nombre }}"
                                        data-total="{{ $categoria->articulos_count }}"
                                        data-url="{{ route('panel.blog.categorias.eliminar', $categoria) }}"
                                        aria-label="Eliminar «{{ $categoria->nombre }}»" title="Eliminar" />
                                @else
                                    <form method="POST" action="{{ route('panel.blog.categorias.eliminar', $categoria) }}"
                                          data-confirmar="¿Seguro que quieres eliminar la categoría «{{ $categoria->nombre }}»? No tiene artículos."
                                          data-confirmar-titulo="Eliminar categoría" data-confirmar-boton="Sí, eliminar">
                                        @csrf
                                        @method('DELETE')
                                        <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                            aria-label="Eliminar «{{ $categoria->nombre }}»" title="Eliminar" />
                                    </form>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif

            @if ($sinCategoria > 0)
                <x-slot:pie>
                    <p class="tabla__secundario">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        Tienes {{ $sinCategoria }} {{ $sinCategoria === 1 ? 'artículo' : 'artículos' }} sin categoría.
                        <a href="{{ route('panel.blog.articulos') }}">Ver artículos</a>
                    </p>
                </x-slot:pie>
            @endif
        </x-panel.tarjeta>

        <x-panel.tarjeta :titulo="$editando ? 'Editar categoría' : 'Nueva categoría'"
            :icono="$editando ? 'fa-solid fa-pen' : 'fa-solid fa-plus'" class="categorias__formulario">
            <form method="POST" novalidate class="formulario__pila"
                  action="{{ $editando ? route('panel.blog.categorias.actualizar', $editando) : route('panel.blog.categorias.guardar') }}">
                @csrf
                @if ($editando)
                    @method('PUT')
                @endif

                <x-panel.campo name="nombre" etiqueta="Nombre" obligatorio :valor="$editando?->nombre" maxlength="120"
                    placeholder="Por ejemplo: Autoestima" />
                <x-panel.campo name="slug" etiqueta="Dirección (opcional)" :valor="$editando?->slug" maxlength="140"
                    ayuda="Se crea sola a partir del nombre." />
                <x-panel.campo name="descripcion" etiqueta="Descripción (opcional)" type="textarea" rows="3" maxlength="255"
                    :valor="$editando?->descripcion" placeholder="Una frase sobre los temas que agrupa." />

                <div class="formulario__acciones">
                    @if ($editando)
                        <x-panel.boton variante="fantasma" :href="route('panel.blog.categorias')">Cancelar</x-panel.boton>
                    @endif
                    <x-panel.boton tipo="submit" icono="fa-solid fa-check">{{ $editando ? 'Guardar cambios' : 'Crear categoría' }}</x-panel.boton>
                </div>
            </form>
        </x-panel.tarjeta>
    </div>
@endsection

@push('modales')
    <x-panel.modal id="modal-borrar-categoria" titulo="Eliminar categoría" icono="fa-solid fa-trash-can" variante="peligro">
        <form method="POST" action="#" id="formulario-borrar-categoria" class="formulario__pila" novalidate>
            @csrf
            @method('DELETE')
            <p data-borrar-texto></p>
            <x-panel.select name="mover_a" etiqueta="¿A qué categoría pasan sus artículos?" id="campo-mover-a"
                :opciones="$categorias->pluck('nombre', 'id')->all()" vacio="Dejarlos sin categoría" />
        </form>

        <x-slot:pie>
            <x-panel.boton variante="fantasma" data-cerrar-modal>Cancelar</x-panel.boton>
            <x-panel.boton tipo="submit" variante="peligro" icono="fa-solid fa-trash-can" form="formulario-borrar-categoria">
                Mover artículos y eliminar
            </x-panel.boton>
        </x-slot:pie>
    </x-panel.modal>
@endpush
