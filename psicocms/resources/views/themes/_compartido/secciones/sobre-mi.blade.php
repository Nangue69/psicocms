<section class="seccion sobre-mi" id="sobre-mi">
    <div class="contenedor sobre-mi__interior">
        <div class="sobre-mi__imagen">
            @if ($web->imagen('sobre_mi_foto'))
                <img src="{{ $web->imagen('sobre_mi_foto') }}" alt="{{ $web->alt('sobre_mi_foto', $nombre.' en consulta') }}" width="520" height="600" loading="lazy">
            @endif

            @if (! empty($ajustes['anios_experiencia']))
                <p class="sobre-mi__sello">
                    <strong>{{ $ajustes['anios_experiencia'] }}</strong>
                    <span>años acompañando</span>

                    @if (! empty($ajustes['numero_colegiado']))
                        <span class="sobre-mi__colegiada">Colegiada nº {{ $ajustes['numero_colegiado'] }}</span>
                    @endif
                </p>
            @endif
        </div>

        <div class="sobre-mi__texto">
            <p class="subtitulo">{{ $ajustes['frase_sobre_mi_subtitulo'] ?? 'Bienvenido a la consulta' }}</p>
            <h2 class="titulo">{{ $ajustes['frase_sobre_mi_titulo'] ?? 'Sobre mí' }}</h2>

            @if (! empty($ajustes['sobre_mi']))
                <div class="texto-rico">{!! $ajustes['sobre_mi'] !!}</div>
            @else
                <p class="texto-rico">{{ $ajustes['descripcion_corta'] ?? '' }}</p>
            @endif

            @if (! empty($ajustes['formacion']) || ! empty($ajustes['enfoque_terapeutico']))
                <div class="sobre-mi__detalles">
                    @if (! empty($ajustes['formacion']))
                        <article class="detalle">
                            <h3 class="detalle__titulo"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> Formación</h3>
                            <div class="texto-rico">{!! $ajustes['formacion'] !!}</div>
                        </article>
                    @endif

                    @if (! empty($ajustes['enfoque_terapeutico']))
                        <article class="detalle">
                            <h3 class="detalle__titulo"><i class="fa-solid fa-compass" aria-hidden="true"></i> Cómo trabajo</h3>
                            <div class="texto-rico">{!! $ajustes['enfoque_terapeutico'] !!}</div>
                        </article>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
