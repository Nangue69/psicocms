@extends('panel.layouts.app')

@section('titulo', 'Redes sociales')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/redes.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Redes sociales"
        subtitulo="Pega la dirección de tus perfiles y aparecerán en el pie de tu web." />

    @unless ($seccionActiva)
        <x-panel.aviso tipo="atencion" titulo="Las redes están apagadas" class="redes__aviso">
            Ahora mismo no se ven en tu web, aunque las rellenes.
            <a href="{{ route('panel.config.secciones') }}">Enciéndelas en Secciones activas</a>.
        </x-panel.aviso>
    @endunless

    <form method="POST" action="{{ route('panel.web.redes.guardar') }}" class="redes">
        @csrf
        @method('PUT')

        <x-panel.tarjeta titulo="Tus perfiles"
            subtitulo="Deja en blanco las que no uses: solo se pintan las que tengan enlace.">
            <ul class="redes__lista">
                @foreach ($redes as $clave => $red)
                    @php
                        $id = 'red-'.$clave;
                        $valor = old('redes.'.$clave, $enlaces[$clave]);
                    @endphp

                    <li class="red">
                        <label class="red__icono" for="{{ $id }}" title="{{ $red['nombre'] }}">
                            <i class="{{ $red['icono'] }}" aria-hidden="true"></i>
                        </label>

                        <div class="red__campo">
                            <label class="campo__etiqueta" for="{{ $id }}">{{ $red['nombre'] }}</label>
                            <input type="url" class="campo__control @error('redes.'.$clave) campo__control--error @enderror"
                                   id="{{ $id }}" name="redes[{{ $clave }}]" value="{{ $valor }}"
                                   placeholder="{{ $red['ejemplo'] }}" inputmode="url" maxlength="255">

                            @error('redes.'.$clave)
                                <p class="campo__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        @if ($valor)
                            <a class="red__probar" href="{{ $valor }}" target="_blank" rel="noopener noreferrer"
                               title="Abrir {{ $red['nombre'] }} en otra pestaña">
                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                <span class="solo-lectores">Abrir {{ $red['nombre'] }}</span>
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>

        </x-panel.tarjeta>

        <div class="redes__acciones">
            <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar</x-panel.boton>
        </div>
    </form>

    <x-panel.aviso tipo="info" titulo="Un apunte" class="redes__nota">
        Tu WhatsApp no está aquí: se configura en
        <a href="{{ route('panel.web.informacion', ['pestana' => 'contacto']) }}">Información pública › Contacto</a>,
        porque además del icono se usa en los botones de «Escríbeme».
    </x-panel.aviso>
@endsection
