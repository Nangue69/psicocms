@extends('instalacion.layout')

@section('titulo', 'Elige tu diseño')

@php
    $temaElegido = old('tema', $datos['paso5']['tema'] ?? 'serenidad');
    $modoElegido = old('modo', $datos['paso5']['modo'] ?? 'landing');
@endphp

@section('contenido')
    <header class="cabecera">
        <h1 class="cabecera__titulo">Elige el aspecto de tu web</h1>
        <p class="cabecera__descripcion">
            Todos los temas muestran la misma información, solo cambia el estilo.
            Podrás cambiarlo cuando quieras desde el panel sin perder nada.
        </p>
    </header>

    <form method="POST" action="{{ route('instalacion.finalizar') }}" id="formulario-tema">
        @csrf

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">Temas disponibles</h2>
            <p class="tarjeta__descripcion">Pulsa sobre el que más te guste.</p>

            @error('tema')<p class="campo__error" style="margin-bottom:1.4rem">{{ $message }}</p>@enderror

            <div class="temas">
                @foreach ($temas as $clave => $tema)
                    <label class="tema {{ $temaElegido === $clave ? 'tema--elegido' : '' }}" data-tema>
                        <input class="tema__radio" type="radio" name="tema" value="{{ $clave }}"
                               {{ $temaElegido === $clave ? 'checked' : '' }}>

                        <img class="tema__imagen" src="{{ $servicioTemas->urlPrevisualizacion($clave) }}"
                             alt="Vista previa del tema {{ $tema['nombre'] }}" loading="lazy"
                             width="800" height="600">

                        <div class="tema__cuerpo">
                            <span class="tema__nombre">
                                {{ $tema['nombre'] }}
                                <span class="tema__marca"><i class="fa-solid fa-check"></i></span>
                            </span>
                            <p class="tema__descripcion">{{ $tema['descripcion'] }}</p>

                            <div class="tema__paleta">
                                @foreach ($tema['paleta'] as $color)
                                    <span class="tema__color" style="background: {{ $color }}"></span>
                                @endforeach
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">¿Cómo quieres organizar la web?</h2>
            <p class="tarjeta__descripcion">También se puede cambiar después.</p>

            @error('modo')<p class="campo__error" style="margin-bottom:1.4rem">{{ $message }}</p>@enderror

            <div class="modos">
                <label class="modo {{ $modoElegido === 'landing' ? 'modo--elegido' : '' }}" data-modo>
                    <input class="modo__radio" type="radio" name="modo" value="landing"
                           {{ $modoElegido === 'landing' ? 'checked' : '' }}>
                    <span class="modo__icono"><i class="fa-solid fa-scroll"></i></span>
                    <span>
                        <span class="modo__titulo">Una sola página</span>
                        <span class="modo__descripcion">
                            Todo seguido, bajando con el ratón. Es lo más sencillo y directo para quien te visita.
                        </span>
                    </span>
                </label>

                <label class="modo {{ $modoElegido === 'multipagina' ? 'modo--elegido' : '' }}" data-modo>
                    <input class="modo__radio" type="radio" name="modo" value="multipagina"
                           {{ $modoElegido === 'multipagina' ? 'checked' : '' }}>
                    <span class="modo__icono"><i class="fa-solid fa-table-columns"></i></span>
                    <span>
                        <span class="modo__titulo">Varias páginas</span>
                        <span class="modo__descripcion">
                            Cada sección con su propia dirección. Mejor si vas a escribir mucho contenido.
                        </span>
                    </span>
                </label>
            </div>
        </div>

        <div class="aviso aviso--exito">
            <i class="fa-solid fa-circle-check aviso__icono"></i>
            <div>
                <strong>Ya está todo listo.</strong>
                Al pulsar el botón creo tu cuenta, guardo tu información y te llevo directamente a tu panel.
            </div>
        </div>

        <div class="acciones">
            <a class="boton boton--fantasma" href="{{ route('instalacion.paso', ['paso' => 4]) }}">
                <i class="fa-solid fa-arrow-left"></i> Atrás
            </a>
            <button type="submit" class="boton boton--secundario" id="boton-finalizar">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Terminar instalación
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/instalacion/paso5.js') }}"></script>
@endpush
