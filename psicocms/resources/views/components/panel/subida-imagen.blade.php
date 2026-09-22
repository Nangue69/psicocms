@props([
    'name',
    'etiqueta' => 'Imagen',
    'actual' => null,
    'ayuda' => 'JPG, PNG o WEBP. Máximo 4 MB.',
    'maxMb' => 4,
    'id' => null,
])

@php
    $id = $id ?? 'subida-'.str_replace(['[', ']', '.'], ['-', '', '-'], $name);
@endphp

<div class="campo">
    <span class="campo__etiqueta">{{ $etiqueta }}</span>

    <div class="subida-imagen" data-subida-imagen data-max-mb="{{ $maxMb }}">
        <label class="subida-imagen__caja" for="{{ $id }}" data-subida-caja>
            <span class="subida-imagen__marcador" data-subida-marcador @if ($actual) hidden @endif>
                <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                Pulsa o arrastra una imagen
            </span>
            <img class="subida-imagen__previa" data-subida-previa src="{{ $actual ?? '' }}"
                 alt="{{ $actual ? 'Imagen actual' : '' }}" @unless ($actual) hidden @endunless>
            <input type="file" class="subida-imagen__entrada" id="{{ $id }}" name="{{ $name }}"
                   accept="image/jpeg,image/png,image/webp" data-subida-entrada {{ $attributes }}>
        </label>

        <div class="subida-imagen__lado">
            @if ($ayuda)<p class="campo__ayuda">{{ $ayuda }}</p>@endif
            <p class="subida-imagen__archivo" data-subida-archivo aria-live="polite"></p>
            {{ $slot }}
            @error($name)
                <p class="campo__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
