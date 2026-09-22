@props(['tipo' => 'info', 'titulo' => null, 'icono' => null, 'descartable' => false])

@php
    $iconos = [
        'info' => 'fa-solid fa-circle-info',
        'exito' => 'fa-solid fa-circle-check',
        'atencion' => 'fa-solid fa-triangle-exclamation',
        'error' => 'fa-solid fa-circle-exclamation',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'aviso aviso--'.$tipo, 'role' => $tipo === 'error' ? 'alert' : 'status']) }}
     @if ($descartable) data-aviso-descartable @endif>
    <i class="aviso__icono {{ $icono ?? $iconos[$tipo] ?? $iconos['info'] }}" aria-hidden="true"></i>
    <div class="aviso__contenido">
        @if ($titulo)<p class="aviso__titulo">{{ $titulo }}</p>@endif
        {{ $slot }}
    </div>
    @if ($descartable)
        <button type="button" class="aviso__cerrar" data-cerrar-aviso aria-label="Cerrar aviso">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    @endif
</div>
