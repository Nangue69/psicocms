@props(['id', 'titulo', 'icono' => null, 'tamano' => null, 'variante' => null])

@php
    $clases = collect(['modal', $tamano ? 'modal--'.$tamano : null, $variante ? 'modal--'.$variante : null])
        ->filter()->implode(' ');
@endphp

<div {{ $attributes->merge(['class' => $clases]) }}
     id="{{ $id }}" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-titulo" hidden data-modal>
    <div class="modal__fondo" data-cerrar-modal></div>

    <div class="modal__caja">
        <header class="modal__cabecera">
            @if ($icono)
                <span class="modal__icono"><i class="{{ $icono }}" aria-hidden="true"></i></span>
            @endif
            <h2 class="modal__titulo" id="{{ $id }}-titulo" data-modal-titulo>{{ $titulo }}</h2>
            <button type="button" class="modal__cerrar" data-cerrar-modal aria-label="Cerrar">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </header>

        <div class="modal__cuerpo">
            {{ $slot }}
        </div>

        @isset($pie)
            <footer class="modal__pie">{{ $pie }}</footer>
        @endisset
    </div>
</div>
