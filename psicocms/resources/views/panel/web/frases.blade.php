@extends('panel.layouts.app')

@section('titulo', 'Frases públicas')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/frases.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/frases.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Frases públicas"
        subtitulo="Los textos que tu web escribe por su cuenta. Cámbialos para que suenen como hablas tú.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" href="{{ route('panel.web.temas') }}" icono="fa-regular fa-eye">
                Ver cómo queda
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <x-panel.aviso tipo="info" titulo="Cómo funciona" class="frases__aviso">
        Aquí no está tu contenido (eso se edita en cada sección), sino los <strong>títulos y botones</strong>
        que acompañan a cada bloque. Si dejas uno en blanco, vuelve a su texto original.
    </x-panel.aviso>

    <form method="POST" action="{{ route('panel.web.frases.guardar') }}" class="frases">
        @csrf
        @method('PUT')

        @foreach ($grupos as $grupo => $frases)
            <x-panel.tarjeta :titulo="$grupo" class="frases__grupo">
                @foreach ($frases as $clave => $frase)
                    @php
                        $id = 'frase-'.$clave;
                        $valor = old('frases.'.$clave, $valores[$clave]);
                        $esOriginal = $valor === $frase['original'];
                    @endphp

                    <div class="frase" data-frase>
                        <label class="campo__etiqueta" for="{{ $id }}">{{ $frase['etiqueta'] }}</label>

                        <div class="frase__control">
                            <input type="text" class="campo__control" id="{{ $id }}"
                                   name="frases[{{ $clave }}]" value="{{ $valor }}" maxlength="300"
                                   data-original="{{ $frase['original'] }}">

                            <x-panel.boton variante="fantasma" tipo="button" icono="fa-solid fa-rotate-left"
                                data-restaurar-frase title="Volver al texto original"
                                :desactivado="$esOriginal">Original</x-panel.boton>
                        </div>

                        <p class="frase__original" data-original-texto @if ($esOriginal) hidden @endif>
                            Texto original: «{{ $frase['original'] }}»
                        </p>

                        @error('frases.'.$clave)
                            <p class="campo__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </x-panel.tarjeta>
        @endforeach

        <div class="frases__acciones">
            <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar cambios</x-panel.boton>
        </div>
    </form>
@endsection
