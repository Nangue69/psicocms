{{-- Cabecera de las paginas interiores: da el h1 unico de la pagina y su miga de pan --}}
<section class="portada-pagina">
    <div class="contenedor portada-pagina__interior">
        <nav class="miga" aria-label="Estás aquí">
            <a href="{{ $web->enlace('inicio', $modo) }}">Inicio</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $seo['h1'] ?? $datosPagina['titulo'] }}</span>
        </nav>

        <h1 class="portada-pagina__titulo">{{ $seo['h1'] ?? $datosPagina['titulo'] }}</h1>

        @if (! empty($seo['descripcion']))
            <p class="portada-pagina__texto">{{ $seo['descripcion'] }}</p>
        @endif
    </div>
</section>
