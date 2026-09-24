@props([
    'variante' => 'primario',
    'href' => null,
    'icono' => null,
    'iconoDerecha' => null,
    'tamano' => null,
    'tipo' => 'button',
    'bloque' => false,
    'soloIcono' => false,
    'desactivado' => false,
])

@php
    $clases = collect([
        'boton',
        'boton--'.$variante,
        $tamano ? 'boton--'.$tamano : null,
        $bloque ? 'boton--bloque' : null,
        $soloIcono ? 'boton--icono' : null,
    ])->filter()->implode(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $clases]) }}>
        @if ($icono)<i class="{{ $icono }}" aria-hidden="true"></i>@endif
        @if (! $slot->isEmpty())<span>{{ $slot }}</span>@endif
        @if ($iconoDerecha)<i class="{{ $iconoDerecha }}" aria-hidden="true"></i>@endif
    </a>
@else
    <button type="{{ $tipo }}" @disabled($desactivado) {{ $attributes->merge(['class' => $clases]) }}>
        @if ($icono)<i class="{{ $icono }}" aria-hidden="true"></i>@endif
        @if (! $slot->isEmpty())<span>{{ $slot }}</span>@endif
        @if ($iconoDerecha)<i class="{{ $iconoDerecha }}" aria-hidden="true"></i>@endif
    </button>
@endif
