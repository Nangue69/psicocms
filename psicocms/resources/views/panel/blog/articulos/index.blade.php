@extends('panel.layouts.app')

@section('titulo', 'Blog')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/blog.css') }}">
@endpush

@php
    use App\Models\Articulo;

    $opcionesEstado = collect(Articulo::ESTADOS)->map(fn ($e) => $e['texto'])->all();
    $hayFiltros = collect($filtros)->filter()->isNotEmpty();
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Blog" subtitulo="Escribe y publica artículos para tu web.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.blog.categorias')" icono="fa-solid fa-tags">Categorías</x-panel.boton>
            <x-panel.boton :href="route('panel.blog.articulos.crear')" icono="fa-solid fa-pen-to-square">Nuevo artículo</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <div class="blog__estadisticas">
        <x-panel.tarjeta-estadistica etiqueta="Total de artículos" :valor="$totales['total']" icono="fa-regular fa-newspaper"
            :href="route('panel.blog.articulos')" />
        <x-panel.tarjeta-estadistica etiqueta="Publicados" :valor="$totales['publicados']" icono="fa-regular fa-circle-check" color="lavanda"
            :href="route('panel.blog.articulos', ['estado' => 'publicado'])" />
        <x-panel.tarjeta-estadistica etiqueta="Borradores" :valor="$totales['borradores']" icono="fa-regular fa-file-lines" color="salvia"
            :href="route('panel.blog.articulos', ['estado' => 'borrador'])" />
    </div>

    <x-panel.tarjeta sin-relleno>
        <div class="blog__barra">
            <x-panel.filtros :limpiar="route('panel.blog.articulos')">
                <x-panel.campo name="q" :valor="$filtros['q']" icono="fa-solid fa-magnifying-glass"
                    placeholder="Buscar artículos…" aria-label="Buscar por título o resumen" />
                <x-panel.select name="categoria" :opciones="$categorias" :seleccionado="$filtros['categoria']"
                    vacio="Todas las categorías" aria-label="Categoría" />
                <x-panel.select name="estado" :opciones="$opcionesEstado" :seleccionado="$filtros['estado']"
                    vacio="Todos los estados" aria-label="Estado" />
            </x-panel.filtros>
        </div>

        @if ($articulos->isEmpty())
            @if ($hayFiltros)
                <x-panel.estado-vacio icono="fa-solid fa-magnifying-glass" titulo="No hay artículos con esos filtros"
                    texto="Prueba a quitar algún filtro o a buscar con otras palabras.">
                    <x-panel.boton variante="fantasma" :href="route('panel.blog.articulos')">Quitar filtros</x-panel.boton>
                </x-panel.estado-vacio>
            @else
                <x-panel.estado-vacio icono="fa-solid fa-feather-pointed" titulo="Todavía no has escrito ningún artículo"
                    texto="Compartir lo que sabes ayuda a que nuevos pacientes te conozcan. Empieza por un tema que te pregunten a menudo.">
                    <x-panel.boton :href="route('panel.blog.articulos.crear')" icono="fa-solid fa-pen-to-square">Escribir mi primer artículo</x-panel.boton>
                </x-panel.estado-vacio>
            @endif
        @else
            <x-panel.tabla descripcion="Artículos del blog">
                <x-slot:cabecera>
                    <th scope="col">Título del artículo</th>
                    <th scope="col">Categoría</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="tabla__celda-acciones">Acciones</th>
                </x-slot:cabecera>

                @foreach ($articulos as $articulo)
                    @php $estado = Articulo::ESTADOS[$articulo->estado_visible]; @endphp
                    <tr>
                        <td>
                            <a class="blog__articulo" href="{{ route('panel.blog.articulos.editar', $articulo) }}">
                                <span class="blog__miniatura">
                                    @if ($articulo->imagen_url)
                                        <img src="{{ $articulo->imagen_url }}" alt="" loading="lazy">
                                    @else
                                        <i class="fa-regular fa-image" aria-hidden="true"></i>
                                    @endif
                                </span>
                                <span class="blog__textos">
                                    <span class="blog__titulo">{{ $articulo->titulo }}</span>
                                    @if ($articulo->extracto)
                                        <span class="tabla__secundario blog__extracto">{{ \Illuminate\Support\Str::limit($articulo->extracto, 90) }}</span>
                                    @endif
                                </span>
                            </a>
                        </td>
                        <td>{{ $articulo->categoria?->nombre ?? 'Sin categoría' }}</td>
                        <td class="blog__fecha">
                            @if ($articulo->estado === 'publicado' && $articulo->publicado_en)
                                {{ $articulo->publicado_en->translatedFormat('j M Y') }}
                            @else
                                <span class="tabla__secundario">Editado {{ $articulo->updated_at->translatedFormat('j M') }}</span>
                            @endif
                        </td>
                        <td><x-panel.badge :tipo="$estado['badge']" :icono="$estado['icono']">{{ $estado['texto'] }}</x-panel.badge></td>
                        <td class="tabla__celda-acciones">
                            <span class="tabla__acciones">
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.blog.articulos.editar', $articulo)"
                                    aria-label="Editar «{{ $articulo->titulo }}»" title="Editar" />
                                <form method="POST" action="{{ route('panel.blog.articulos.eliminar', $articulo) }}"
                                      data-confirmar="¿Seguro que quieres eliminar el artículo «{{ $articulo->titulo }}»? No se puede deshacer."
                                      data-confirmar-titulo="Eliminar artículo" data-confirmar-boton="Sí, eliminar">
                                    @csrf
                                    @method('DELETE')
                                    <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                        aria-label="Eliminar «{{ $articulo->titulo }}»" title="Eliminar" />
                                </form>
                            </span>
                        </td>
                    </tr>
                @endforeach
            </x-panel.tabla>
        @endif

        @if ($articulos->total() > 0)
            <x-slot:pie>
                <x-panel.paginacion :paginador="$articulos" elemento="artículos" />
            </x-slot:pie>
        @endif
    </x-panel.tarjeta>
@endsection
