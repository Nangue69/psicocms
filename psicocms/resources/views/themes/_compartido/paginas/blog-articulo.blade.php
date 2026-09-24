@extends($temas->layout('multipagina'))

@php $secciones = []; @endphp

@section('contenido')
    <article class="articulo">
        <div class="contenedor articulo__interior">
            <nav class="miga" aria-label="Estás aquí">
                <a href="{{ $web->enlace('inicio', $modo) }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('publico.blog') }}">Blog</a>

                @if ($articulo->categoria)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('publico.blog.categoria', $articulo->categoria->slug) }}">
                        {{ $articulo->categoria->nombre }}
                    </a>
                @endif
            </nav>

            <header class="articulo__cabecera">
                <h1 class="articulo__titulo">{{ $articulo->titulo }}</h1>

                <p class="articulo__meta">
                    @if ($articulo->categoria)
                        <a class="etiqueta-pequena"
                           href="{{ route('publico.blog.categoria', $articulo->categoria->slug) }}">
                            {{ $articulo->categoria->nombre }}
                        </a>
                    @endif

                    <time datetime="{{ $articulo->publicado_en->toDateString() }}">
                        {{ $articulo->publicado_en->translatedFormat('j \d\e F \d\e Y') }}
                    </time>

                    <span><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $minutos }} min de lectura</span>
                </p>

                @if ($articulo->extracto)
                    <p class="articulo__entradilla">{{ $articulo->extracto }}</p>
                @endif
            </header>

            @if ($articulo->imagen_url)
                <img class="articulo__imagen" src="{{ $articulo->imagen_url }}" alt="{{ $articulo->titulo }}"
                     width="1200" height="675">
            @endif

            <div class="articulo__cuerpo texto-rico">
                {!! $articulo->contenido !!}
            </div>

            <footer class="articulo__pie">
                <p class="compartir__titulo">¿Te ha servido? Compártelo</p>

                <div class="compartir" data-compartir>
                    <a class="compartir__boton" href="{{ $compartir['whatsapp'] }}" target="_blank" rel="noopener noreferrer"
                       aria-label="Compartir por WhatsApp">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    </a>
                    <a class="compartir__boton" href="{{ $compartir['twitter'] }}" target="_blank" rel="noopener noreferrer"
                       aria-label="Compartir en X">
                        <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
                    </a>
                    <a class="compartir__boton" href="{{ $compartir['linkedin'] }}" target="_blank" rel="noopener noreferrer"
                       aria-label="Compartir en LinkedIn">
                        <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                    </a>

                    <button type="button" class="compartir__boton" data-copiar-enlace
                            data-enlace="{{ $compartir['url'] }}" aria-label="Copiar el enlace">
                        <i class="fa-regular fa-copy" aria-hidden="true"></i>
                    </button>

                    <span class="compartir__aviso" data-copiado role="status" hidden>Enlace copiado</span>
                </div>
            </footer>
        </div>
    </article>

    @if ($relacionados->isNotEmpty())
        <section class="seccion seccion--alterna">
            <div class="contenedor">
                <header class="seccion__cabecera">
                    <h2 class="titulo">Te puede interesar</h2>
                </header>

                <div class="rejilla rejilla--tres">
                    @foreach ($relacionados as $otro)
                        <article class="tarjeta-articulo">
                            <a class="tarjeta-articulo__imagen" href="{{ route('publico.articulo', $otro->slug) }}">
                                @if ($otro->imagen_url)
                                    <img src="{{ $otro->imagen_url }}" alt="{{ $otro->titulo }}"
                                         width="400" height="225" loading="lazy">
                                @else
                                    <span class="tarjeta-articulo__vacia"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>
                                @endif
                            </a>

                            <div class="tarjeta-articulo__cuerpo">
                                <p class="tarjeta-articulo__meta">
                                    @if ($otro->categoria)
                                        <span class="etiqueta-pequena">{{ $otro->categoria->nombre }}</span>
                                    @endif
                                    <time datetime="{{ $otro->publicado_en->toDateString() }}">
                                        {{ $otro->publicado_en->translatedFormat('j \d\e F \d\e Y') }}
                                    </time>
                                </p>

                                <h3 class="tarjeta-articulo__titulo">
                                    <a href="{{ route('publico.articulo', $otro->slug) }}">{{ $otro->titulo }}</a>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include($temas->vista('cta', $tema), ['seccion' => 'cta'])
@endsection
