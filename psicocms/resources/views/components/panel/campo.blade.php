@props([
    'name',
    'etiqueta' => null,
    'type' => 'text',
    'valor' => null,
    'ayuda' => null,
    'icono' => null,
    'obligatorio' => false,
    'id' => null,
])

@php
    $id = $id ?? 'campo-'.str_replace(['[', ']', '.'], ['-', '', '-'], $name);
    $claveError = str_replace(['[', ']'], ['.', ''], $name);
    $conError = $errors->has($claveError);
    $valorActual = $type === 'password' ? null : old($claveError, $valor);
    $clasesControl = collect([
        'campo__control',
        $icono ? 'campo__control--con-icono' : null,
        $conError ? 'campo__control--error' : null,
    ])->filter()->implode(' ');
    $describe = collect([$ayuda ? $id.'-ayuda' : null, $conError ? $id.'-error' : null])->filter()->implode(' ');
@endphp

<div class="campo">
    @if ($etiqueta)
        <label class="campo__etiqueta" for="{{ $id }}">
            {{ $etiqueta }}
            @if ($obligatorio)<span class="campo__obligatorio" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <div class="campo__envoltura">
        @if ($icono)<i class="campo__icono {{ $icono }}" aria-hidden="true"></i>@endif

        @if ($type === 'textarea')
            <textarea id="{{ $id }}" name="{{ $name }}"
                      @if ($obligatorio) required @endif
                      @if ($conError) aria-invalid="true" @endif
                      @if ($describe) aria-describedby="{{ $describe }}" @endif
                      {{ $attributes->merge(['class' => $clasesControl]) }}>{{ $valorActual }}</textarea>
        @else
            <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
                   @if ($valorActual !== null) value="{{ $valorActual }}" @endif
                   @if ($obligatorio) required @endif
                   @if ($conError) aria-invalid="true" @endif
                   @if ($describe) aria-describedby="{{ $describe }}" @endif
                   {{ $attributes->merge(['class' => $clasesControl]) }}>
        @endif
    </div>

    @if ($ayuda)
        <p class="campo__ayuda" id="{{ $id }}-ayuda">{{ $ayuda }}</p>
    @endif

    @error($claveError)
        <p class="campo__error" id="{{ $id }}-error">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}
        </p>
    @enderror
</div>
