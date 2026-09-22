@props([
    'name',
    'etiqueta' => null,
    'opciones' => [],
    'seleccionado' => null,
    'vacio' => null,
    'ayuda' => null,
    'obligatorio' => false,
    'id' => null,
])

@php
    $id = $id ?? 'campo-'.str_replace(['[', ']', '.'], ['-', '', '-'], $name);
    $claveError = str_replace(['[', ']'], ['.', ''], $name);
    $conError = $errors->has($claveError);
    $actual = (string) old($claveError, $seleccionado);
@endphp

<div class="campo">
    @if ($etiqueta)
        <label class="campo__etiqueta" for="{{ $id }}">
            {{ $etiqueta }}
            @if ($obligatorio)<span class="campo__obligatorio" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <select id="{{ $id }}" name="{{ $name }}"
            @if ($obligatorio) required @endif
            @if ($conError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->merge(['class' => 'campo__control'.($conError ? ' campo__control--error' : '')]) }}>
        @if ($vacio !== null)
            <option value="">{{ $vacio }}</option>
        @endif
        @foreach ($opciones as $valor => $texto)
            <option value="{{ $valor }}" @selected($actual === (string) $valor)>{{ $texto }}</option>
        @endforeach
    </select>

    @if ($ayuda)
        <p class="campo__ayuda">{{ $ayuda }}</p>
    @endif

    @error($claveError)
        <p class="campo__error" id="{{ $id }}-error">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}
        </p>
    @enderror
</div>
