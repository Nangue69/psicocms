@props(['valor' => null, 'etiqueta' => 'Icono', 'iconos' => null])

{{-- Elegir icono de Font Awesome: vista previa en vivo y una lista corta de sugerencias. --}}

@php
    $actual = old('icono', $valor) ?: 'fa-solid fa-heart';
    $sugerencias = $iconos ?? [
        'fa-solid fa-heart' => 'Corazón',
        'fa-solid fa-brain' => 'Mente',
        'fa-solid fa-hands-holding-heart' => 'Acompañar',
        'fa-solid fa-comments' => 'Hablar',
        'fa-solid fa-couch' => 'Consulta',
        'fa-solid fa-video' => 'Online',
        'fa-solid fa-user-group' => 'Pareja o familia',
        'fa-solid fa-child-reaching' => 'Infantil',
        'fa-solid fa-spa' => 'Calma',
        'fa-solid fa-seedling' => 'Crecimiento',
        'fa-solid fa-lightbulb' => 'Claridad',
        'fa-solid fa-shield-heart' => 'Protección',
        'fa-solid fa-face-smile' => 'Bienestar',
        'fa-solid fa-moon' => 'Descanso',
        'fa-solid fa-puzzle-piece' => 'Encajar',
        'fa-solid fa-handshake' => 'Confianza',
    ];
@endphp

<div class="campo selector-icono" data-selector-icono>
    <span class="campo__etiqueta">{{ $etiqueta }}</span>

    <div class="selector-icono__actual">
        <span class="icono-previa {{ $actual }}" data-icono-previa aria-hidden="true"></span>
        <input type="text" name="icono" class="campo__control{{ $errors->has('icono') ? ' campo__control--error' : '' }}"
               value="{{ $actual }}" maxlength="60" autocomplete="off" aria-label="Código del icono">
    </div>

    <div class="selector-icono__lista">
        @foreach ($sugerencias as $icono => $nombre)
            <button type="button" @class(['icono-opcion', 'icono-opcion--activo' => $actual === $icono])
                    data-icono="{{ $icono }}" title="{{ $nombre }}" aria-label="Usar el icono {{ $nombre }}">
                <i class="{{ $icono }}" aria-hidden="true"></i>
            </button>
        @endforeach
    </div>

    <p class="campo__ayuda">
        Pulsa uno o escribe el código de cualquier icono de
        <a href="https://fontawesome.com/search?ic=free" target="_blank" rel="noopener">Font Awesome</a>.
    </p>

    @error('icono')
        <p class="campo__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>
    @enderror
</div>
