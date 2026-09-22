@props(['etiqueta', 'valor', 'icono', 'color' => 'primario', 'detalle' => null, 'href' => null])

@php $etiquetaHtml = $href ? 'a' : 'div'; @endphp

<{{ $etiquetaHtml }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'estadistica estadistica--'.$color]) }}>
    <span class="estadistica__icono"><i class="{{ $icono }}" aria-hidden="true"></i></span>
    <span class="estadistica__textos">
        <span class="estadistica__etiqueta">{{ $etiqueta }}</span>
        <span class="estadistica__valor">{{ $valor }}</span>
        @if ($detalle)<span class="estadistica__detalle">{{ $detalle }}</span>@endif
    </span>
</{{ $etiquetaHtml }}>
