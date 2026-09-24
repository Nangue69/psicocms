@extends($temas->layout('multipagina'))

@php $secciones = []; @endphp

@section('contenido')
    <section class="seccion blog-listado">
        <div class="contenedor">
            @if ($categorias->isNotEmpty())
                <nav class="categorias" aria-label="Categorías del blog">
                    <a @class(['categorias__chip', 'categorias__chip--activa' => ! $categoriaActiva])
                       href="{{ route('publico.blog') }}"
                       @if (! $categoriaActiva) aria-current="page" @endif>Todos</a>

                    @foreach ($categorias as $categoria)
                        <a @class(['categorias__chip', 'categorias__chip--activa' => $categoriaActiva?->id === $categoria->id])
                           href="{{ route('publico.blog.categoria', $categoria->slug) }}"
                           @if ($categoriaActiva?->id === $categoria->id) aria-current="page" @endif>
                            {{ $categoria->nombre }}
                            <span class="categorias__cuenta">{{ $categoria->articulos_count }}</span>
                        </a>
                    @endforeach
                </nav>
            @endif

            @if ($articulos->isEmpty())
                <div class="vacio">
                    <span class="vacio__icono" aria-hidden="true"><i class="fa-regular fa-newspaper"></i></span>
                    <h2 class="vacio__titulo">
                        {{ $categoriaActiva ? 'Todavía no hay nada en esta categoría' : 'El blog aún está en blanco' }}
                    </h2>
                    <p class="vacio__texto">
                        {{ $categoriaActiva
                            ? 'Prueba con otra categoría o vuelve en unos días.'
                            : 'Estoy preparando los primeros artículos. Vuelve pronto.' }}
                    </p>

                    @if ($categoriaActiva)
                        <a class="boton boton--contorno" href="{{ route('publico.blog') }}">Ver todos los artículos</a>
                    @endif
                </div>
            @else
                <div class="rejilla rejilla--tres">
                    @foreach ($articulos as $articulo)
                        <article class="tarjeta-articulo">
                            <a class="tarjeta-articulo__imagen" href="{{ route('publico.articulo', $articulo->slug) }}">
                                @if ($articulo->imagen_url)
                                    <img src="{{ $articulo->imagen_url }}" alt="{{ $articulo->titulo }}"
                                         width="400" height="225" loading="lazy">
                                @else
                                    <span class="tarjeta-articulo__vacia"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>
                                @endif
                            </a>

                            <div class="tarjeta-articulo__cuerpo">
                                <p class="tarjeta-articulo__meta">
                                    @if ($articulo->categoria)
                                        <span class="etiqueta-pequena">{{ $articulo->categoria->nombre }}</span>
                                    @endif
                                    <time datetime="{{ $articulo->publicado_en->toDateString() }}">
                                        {{ $articulo->publicado_en->translatedFormat('j \d\e F \d\e Y') }}
                                    </time>
                                </p>

                                <h2 class="tarjeta-articulo__titulo">
                                    <a href="{{ route('publico.articulo', $articulo->slug) }}">{{ $articulo->titulo }}</a>
                                </h2>

                                @if ($articulo->extracto)
                                    <p class="tarjeta-articulo__texto">{{ Str::limit($articulo->extracto, 140) }}</p>
                                @endif

                                <a class="enlace-flecha" href="{{ route('publico.articulo', $articulo->slug) }}">
                                    {{ $ajustes['frase_boton_ver_mas'] ?? 'Ver más' }}
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($articulos->hasPages())
                    <nav class="paginacion-web" aria-label="Páginas del blog">
                        @if ($articulos->onFirstPage())
                            <span class="paginacion-web__enlace paginacion-web__enlace--inactivo">
                                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i> Anterior
                            </span>
                        @else
                            <a class="paginacion-web__enlace" href="{{ $articulos->previousPageUrl() }}" rel="prev">
                                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i> Anterior
                            </a>
                        @endif

                        <span class="paginacion-web__cuenta">
                            Página {{ $articulos->currentPage() }} de {{ $articulos->lastPage() }}
                        </span>

                        @if ($articulos->hasMorePages())
                            <a class="paginacion-web__enlace" href="{{ $articulos->nextPageUrl() }}" rel="next">
                                Siguiente <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            </a>
                        @else
                            <span class="paginacion-web__enlace paginacion-web__enlace--inactivo">
                                Siguiente <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            </span>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>

    @include($temas->vista('cta', $tema), ['seccion' => 'cta'])
@endsection
