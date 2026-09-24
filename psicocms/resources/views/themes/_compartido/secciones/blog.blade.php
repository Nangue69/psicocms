@php
    // La pagina de cada articulo llega en la FASE 18: hasta entonces las tarjetas no enlazan a ninguna parte
    $verArticulo = fn ($articulo) => Illuminate\Support\Facades\Route::has('publico.articulo')
        ? route('publico.articulo', $articulo->slug)
        : null;
@endphp

@if ($articulos->isNotEmpty())
    <section class="seccion blog" id="blog">
        <div class="contenedor">
            <header class="seccion__cabecera">
                <p class="subtitulo">{{ $ajustes['frase_blog_subtitulo'] ?? 'Desde el blog' }}</p>
                <h2 class="titulo">{{ $ajustes['frase_blog_titulo'] ?? 'Últimas publicaciones y artículos' }}</h2>
            </header>

            <div class="rejilla rejilla--tres">
                @foreach ($articulos as $articulo)
                    <article class="tarjeta-articulo">
                        @php $enlace = $verArticulo($articulo); @endphp

                        <{{ $enlace ? 'a' : 'div' }} class="tarjeta-articulo__imagen" @if ($enlace) href="{{ $enlace }}" @endif>
                            @if ($articulo->imagen_url)
                                <img src="{{ $articulo->imagen_url }}" alt="{{ $articulo->titulo }}"
                                     width="400" height="225" loading="lazy">
                            @else
                                <span class="tarjeta-articulo__vacia"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>
                            @endif
                        </{{ $enlace ? 'a' : 'div' }}>

                        <div class="tarjeta-articulo__cuerpo">
                            <p class="tarjeta-articulo__meta">
                                @if ($articulo->categoria)
                                    <span class="etiqueta-pequena">{{ $articulo->categoria->nombre }}</span>
                                @endif
                                <span>{{ optional($articulo->publicado_en)->translatedFormat('j \d\e F \d\e Y') }}</span>
                            </p>

                            <h3 class="tarjeta-articulo__titulo">
                                @if ($enlace)
                                    <a href="{{ $enlace }}">{{ $articulo->titulo }}</a>
                                @else
                                    {{ $articulo->titulo }}
                                @endif
                            </h3>

                            @if ($articulo->extracto)
                                <p class="tarjeta-articulo__texto">{{ \Illuminate\Support\Str::limit($articulo->extracto, 120) }}</p>
                            @endif

                            @if ($enlace)
                                <a class="enlace-flecha" href="{{ $enlace }}">
                                    {{ $ajustes['frase_boton_ver_mas'] ?? 'Ver más' }}
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <p class="seccion__pie">
                <a class="boton boton--contorno" href="{{ $web->enlace('blog', $modo) }}">Ver todos los artículos</a>
            </p>
        </div>
    </section>
@endif
