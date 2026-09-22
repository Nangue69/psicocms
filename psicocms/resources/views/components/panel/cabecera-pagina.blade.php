@props(['titulo', 'subtitulo' => null])

<header {{ $attributes->merge(['class' => 'cabecera-pagina']) }}>
    <div class="cabecera-pagina__textos">
        <h1 class="cabecera-pagina__titulo">{{ $titulo }}</h1>
        @if ($subtitulo)
            <p class="cabecera-pagina__subtitulo">{{ $subtitulo }}</p>
        @endif
    </div>

    @isset($acciones)
        <div class="cabecera-pagina__acciones">{{ $acciones }}</div>
    @endisset
</header>
