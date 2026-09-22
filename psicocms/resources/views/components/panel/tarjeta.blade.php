@props(['titulo' => null, 'subtitulo' => null, 'icono' => null, 'sinRelleno' => false])

<section {{ $attributes->merge(['class' => 'tarjeta']) }}>
    @if ($titulo || isset($acciones))
        <header class="tarjeta__cabecera">
            <div class="tarjeta__titulos">
                @if ($icono)
                    <span class="tarjeta__icono"><i class="{{ $icono }}" aria-hidden="true"></i></span>
                @endif
                <div>
                    @if ($titulo)<h2 class="tarjeta__titulo">{{ $titulo }}</h2>@endif
                    @if ($subtitulo)<p class="tarjeta__subtitulo">{{ $subtitulo }}</p>@endif
                </div>
            </div>

            @isset($acciones)
                <div class="tarjeta__acciones">{{ $acciones }}</div>
            @endisset
        </header>
    @endif

    <div class="tarjeta__cuerpo {{ $sinRelleno ? 'tarjeta__cuerpo--sin-relleno' : '' }}">
        {{ $slot }}
    </div>

    @isset($pie)
        <footer class="tarjeta__pie">{{ $pie }}</footer>
    @endisset
</section>
