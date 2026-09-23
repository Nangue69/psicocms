@extends('panel.layouts.app')

@section('titulo', 'Imágenes de tu web')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/imagenes.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Imágenes de tu web"
        subtitulo="Cambia las fotos de ejemplo por las tuyas. Cada hueco indica el tamaño que le va mejor.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" href="{{ route('panel.web.temas') }}" icono="fa-solid fa-palette">
                Temas visuales
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <x-panel.aviso tipo="info" titulo="Cómo funciona" class="imagenes__aviso">
        Mientras no subas la tuya, cada hueco muestra una <strong>imagen de ejemplo</strong>. En cuanto subes una,
        esa pasa a verse en tu web y puedes volver a la de ejemplo cuando quieras. Las fotos se recortan y se
        optimizan solas, así que no necesitas editarlas antes.
    </x-panel.aviso>

    @foreach ($grupos as $seccion => $huecos)
        <section class="imagenes__grupo">
            <h2 class="imagenes__seccion">{{ $seccion }}</h2>

            <div class="imagenes">
                @foreach ($huecos as $hueco)
                    <x-panel.tarjeta class="imagen">
                        <header class="imagen__cabecera">
                            <div>
                                <h3 class="imagen__nombre">{{ $hueco['nombre'] }}</h3>
                                <p class="imagen__medidas">
                                    <i class="fa-solid fa-crop-simple" aria-hidden="true"></i>
                                    Tamaño ideal: {{ $hueco['medidas'] }}
                                </p>
                            </div>

                            <x-panel.badge :tipo="$hueco['personalizada'] ? 'exito' : 'neutro'">
                                {{ $hueco['personalizada'] ? 'Tu imagen' : 'De ejemplo' }}
                            </x-panel.badge>
                        </header>

                        <p class="imagen__ayuda">{{ $hueco['ayuda'] }}</p>

                        <form method="POST" action="{{ route('panel.web.imagenes.guardar', $hueco['clave']) }}"
                              enctype="multipart/form-data" class="imagen__formulario">
                            @csrf

                            <x-panel.subida-imagen :name="'imagen'" :id="'imagen-'.$hueco['clave']"
                                etiqueta="Imagen actual" :actual="$hueco['url']"
                                ayuda="JPG, PNG o WEBP. Máximo 4 MB." />

                            @if ($hueco['alt'])
                                <x-panel.campo :name="'alt'" etiqueta="Descripción de la imagen"
                                    :valor="$hueco['alt_actual']" maxlength="160"
                                    ayuda="Para quien no puede ver la foto y para Google. Ejemplo: «Ana García en su consulta»." />
                            @endif

                            <div class="imagen__acciones">
                                <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar</x-panel.boton>
                            </div>
                        </form>

                        @if ($hueco['personalizada'])
                            <form method="POST" action="{{ route('panel.web.imagenes.restaurar', $hueco['clave']) }}"
                                  class="imagen__restaurar"
                                  data-confirmar="¿Quieres volver a la imagen de ejemplo de «{{ $hueco['nombre'] }}»? Se borrará la que subiste."
                                  data-confirmar-titulo="Volver a la imagen de ejemplo"
                                  data-confirmar-boton="Sí, restaurar">
                                @csrf
                                @method('DELETE')

                                <x-panel.boton tipo="submit" variante="fantasma" icono="fa-solid fa-rotate-left">
                                    Volver a la de ejemplo
                                </x-panel.boton>
                            </form>
                        @endif
                    </x-panel.tarjeta>
                @endforeach
            </div>
        </section>
    @endforeach
@endsection
