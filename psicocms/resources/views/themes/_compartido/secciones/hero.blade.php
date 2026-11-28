@php
    $eslogan = $ajustes['eslogan'] ?? '';
    $destacada = trim((string) ($ajustes['palabra_destacada'] ?? ''));
@endphp

<section class="seccion hero" id="inicio">
    <div class="contenedor hero__interior">
        <div class="hero__texto">
            @if (! empty($ajustes['frase_hero_badge']))
                <p class="etiqueta">
                    <i class="fa-solid fa-heart" aria-hidden="true"></i>
                    {{ $ajustes['frase_hero_badge'] }}
                </p>
            @endif

            <h1 class="hero__titulo">
                @if ($destacada && str_contains($eslogan, $destacada))
                    @php [$antes, $despues] = explode($destacada, $eslogan, 2); @endphp
                    {{ $antes }}<span class="destacado">{{ $destacada }}</span>{{ $despues }}
                @else
                    {{ $eslogan }}
                @endif
            </h1>

            @if (! empty($ajustes['descripcion_corta']))
                <p class="hero__descripcion">{{ $ajustes['descripcion_corta'] }}</p>
            @endif

            <div class="hero__acciones">
                @php $accion = $web->accionPrincipal($modo, $ajustes['frase_hero_boton'] ?? null); @endphp

                @if ($accion)
                    <a class="boton boton--primario boton--grande" href="{{ $accion['url'] }}"
                       @if ($accion['externo']) target="_blank" rel="noopener" @endif>
                        @if ($accion['icono'])<i class="{{ $accion['icono'] }}" aria-hidden="true"></i>@endif
                        {{ $accion['texto'] }}
                    </a>
                @endif

                @if ($contacto['whatsapp_enlace'] && ($accion['url'] ?? null) !== $contacto['whatsapp_enlace'])
                    <a class="boton boton--contorno boton--grande" href="{{ $contacto['whatsapp_enlace'] }}" target="_blank" rel="noopener">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Escríbeme
                    </a>
                @endif
            </div>

            @if ($estadisticas)
                <ul class="hero__cifras">
                    @foreach ($estadisticas as $dato)
                        <li>
                            <strong>{{ $dato['valor'] }}{{ $dato['sufijo'] }}</strong>
                            <span>{{ $dato['texto'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="hero__imagen">
            @if ($web->imagen('hero_retrato'))
                <img src="{{ $web->imagen('hero_retrato') }}" alt="{{ $web->alt('hero_retrato', $nombre) }}" width="560" height="700">
            @endif

            {{-- La acreditacion profesional, a la vista desde el primer momento --}}
            @if (! empty($ajustes['numero_colegiado']))
                <p class="colegiada">
                    <i class="fa-solid fa-certificate" aria-hidden="true"></i>
                    <span>
                        <strong>Colegiada nº {{ $ajustes['numero_colegiado'] }}</strong>
                        <span class="colegiada__pie">Psicóloga acreditada</span>
                    </span>
                </p>
            @endif
        </div>
    </div>
</section>
