@props([
    'name',
    'etiqueta' => null,
    'valor' => null,
    'ayuda' => null,
    'obligatorio' => false,
    'alto' => 400,
    'placeholder' => 'Empieza a escribir aquí…',
    'id' => null,
])

{{-- Editor de texto enriquecido (Jodit). El HTML se limpia siempre en el servidor con App\Support\HtmlSeguro. --}}

@php
    $id = $id ?? 'editor-'.str_replace(['[', ']', '.'], ['-', '', '-'], $name);
    $claveError = str_replace(['[', ']'], ['.', ''], $name);
    $conError = $errors->has($claveError);
@endphp

@once
    @push('estilos')
        <link rel="stylesheet" href="{{ asset_v('vendor/jodit/jodit.min.css') }}">
        <link rel="stylesheet" href="{{ asset_v('css/panel/editor.css') }}">
    @endpush
    @push('scripts')
        <script src="{{ asset_v('vendor/jodit/jodit.min.js') }}" defer></script>
        <script src="{{ asset_v('js/panel/editor.js') }}" defer></script>
    @endpush
@endonce

<div class="campo campo--editor">
    @if ($etiqueta)
        <label class="campo__etiqueta" for="{{ $id }}">
            {{ $etiqueta }}
            @if ($obligatorio)<span class="campo__obligatorio" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <div @class(['editor', 'editor--error' => $conError])>
        <textarea id="{{ $id }}" name="{{ $name }}" class="campo__control editor__texto" rows="12"
                  data-editor data-editor-alto="{{ $alto }}" data-editor-placeholder="{{ $placeholder }}"
                  data-editor-subida="{{ route('panel.api.subir-imagen') }}"
                  @if ($conError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
                  {{ $attributes }}>{{ old($claveError, $valor) }}</textarea>
    </div>

    @if ($ayuda)
        <p class="campo__ayuda">{{ $ayuda }}</p>
    @endif

    @error($claveError)
        <p class="campo__error" id="{{ $id }}-error">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}
        </p>
    @enderror
</div>
