@props(['name', 'etiqueta', 'descripcion' => null, 'marcado' => false, 'id' => null])

@php
    $id = $id ?? 'interruptor-'.str_replace(['[', ']', '.'], ['-', '', '-'], $name);
    $claveError = str_replace(['[', ']'], ['.', ''], $name);
    $activo = (bool) old($claveError, $marcado);
@endphp

<label class="interruptor" for="{{ $id }}">
    {{-- El oculto garantiza que llegue un 0 cuando el interruptor esta apagado --}}
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" class="interruptor__entrada" id="{{ $id }}" name="{{ $name }}" value="1"
           role="switch" @checked($activo) {{ $attributes }}>
    <span class="interruptor__pista" aria-hidden="true"></span>
    <span class="interruptor__textos">
        <span class="interruptor__etiqueta">{{ $etiqueta }}</span>
        @if ($descripcion)
            <span class="interruptor__descripcion">{{ $descripcion }}</span>
        @endif
    </span>
</label>
