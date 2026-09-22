@extends('instalacion.layout')

@section('titulo', 'Tu foto')

@php $fotoGuardada = $datos['paso4']['foto'] ?? null; @endphp

@section('contenido')
    <header class="cabecera">
        <h1 class="cabecera__titulo">Tu foto para la web</h1>
        <p class="cabecera__descripcion">
            Es lo primero que verá quien entre en tu página. Una foto tuya transmite mucha más confianza
            que una imagen de archivo.
        </p>
    </header>

    <form method="POST" action="{{ route('instalacion.guardar.4') }}" enctype="multipart/form-data"
          id="formulario-foto">
        @csrf

        <div class="tarjeta">
            <div class="foto">
                <label class="foto__caja" id="caja-foto" for="foto">
                    @if ($fotoGuardada)
                        <img class="foto__previa" id="foto-previa"
                             src="{{ Storage::url($fotoGuardada) }}" alt="Tu foto">
                    @else
                        <span class="foto__marcador" id="foto-marcador">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            Pulsa aquí o arrastra tu foto
                        </span>
                        <img class="foto__previa" id="foto-previa" src="" alt="" hidden>
                    @endif
                </label>

                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" hidden>

                <div class="foto__lado">
                    <h2 class="tarjeta__titulo">Recomendaciones</h2>
                    <p class="tarjeta__descripcion">Para que quede bien integrada en el diseño.</p>

                    <ul class="foto__consejos">
                        <li>
                            <i class="fa-solid fa-scissors"></i>
                            <span><strong>Preferiblemente sin fondo</strong>, en PNG con el fondo recortado.
                            Así encaja con cualquier tema que elijas.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-user"></i>
                            <span>De medio cuerpo o de hombros hacia arriba, mirando a cámara.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-expand"></i>
                            <span>Al menos 800 píxeles de alto para que se vea nítida.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-weight-hanging"></i>
                            <span>Formato JPG, PNG o WEBP, y como mucho 4 MB.</span>
                        </li>
                    </ul>

                    @error('foto')<p class="campo__error" style="margin-top:1.6rem">{{ $message }}</p>@enderror

                    <p class="campo__ayuda" id="nombre-archivo" style="margin-top:1.6rem"></p>
                </div>
            </div>
        </div>

        <div class="aviso aviso--info">
            <i class="fa-solid fa-circle-info aviso__icono"></i>
            <div>
                Puedes saltarte este paso y subirla más tarde desde
                <strong>Gestión web › Imágenes</strong>. Mientras tanto usaré una imagen de ejemplo.
            </div>
        </div>

        <div class="acciones">
            <a class="boton boton--fantasma" href="{{ route('instalacion.paso', ['paso' => 3]) }}">
                <i class="fa-solid fa-arrow-left"></i> Atrás
            </a>
            <button type="submit" class="boton">
                Continuar <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/instalacion/paso4.js') }}"></script>
@endpush
