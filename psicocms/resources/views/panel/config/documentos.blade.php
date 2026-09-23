@extends('panel.layouts.app')

@section('titulo', 'Documentos legales')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/documentos.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/documentos.js') }}" defer></script>
@endpush

@php use App\Services\DocumentoService; @endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Documentos legales"
        subtitulo="El texto del consentimiento que firman tus pacientes. Los huecos se rellenan solos con sus datos.">
        <x-slot:acciones>
            <x-panel.boton variante="secundario" :href="route('panel.config.documentos.pdf')" icono="fa-solid fa-file-pdf">
                Descargar plantilla vacía
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <form method="POST" action="{{ route('panel.config.documentos.guardar') }}" novalidate class="documentos">
        @csrf
        @method('PUT')

        <div class="documentos__principal">
            <x-panel.tarjeta :titulo="$tipo['titulo']" :icono="$tipo['icono']" :subtitulo="$tipo['descripcion']">
                <div class="formulario__pila">
                    <x-panel.campo name="titulo" etiqueta="Título del documento" obligatorio :valor="$plantilla->titulo"
                        maxlength="190" ayuda="Aparece como título del PDF y en el pie de cada página." />

                    <x-panel.editor name="contenido" etiqueta="Texto del documento" :valor="$plantilla->contenido" :alto="520"
                        placeholder="Escribe aquí el consentimiento que firmarán tus pacientes." />
                </div>
            </x-panel.tarjeta>

            <div class="formulario__acciones">
                <x-panel.boton variante="fantasma" :href="route('panel.config.documentos.pdf')" icono="fa-regular fa-eye">
                    Ver cómo queda en PDF
                </x-panel.boton>
                <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar plantilla</x-panel.boton>
            </div>
        </div>

        <aside class="documentos__lateral">
            <x-panel.tarjeta titulo="Datos que se rellenan solos" icono="fa-solid fa-wand-magic-sparkles"
                subtitulo="Pulsa uno para insertarlo donde tengas el cursor.">
                <div class="placeholders">
                    @foreach (DocumentoService::PLACEHOLDERS as $grupo => $campos)
                        <div class="placeholders__grupo">
                            <h3 class="placeholders__titulo">{{ $grupo }}</h3>
                            <div class="placeholders__lista">
                                @foreach ($campos as $clave => $etiqueta)
                                    @php $hueco = DocumentoService::hueco($clave); @endphp
                                    <button type="button" class="placeholder" data-insertar="{{ $hueco }}">
                                        <span class="placeholder__etiqueta">{{ $etiqueta }}</span>
                                        <code class="placeholder__codigo">{{ $hueco }}</code>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <x-slot:pie>
                    <p class="tabla__secundario">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        Si un dato está vacío en la ficha del paciente, en el PDF sale una línea para rellenar a mano.
                    </p>
                </x-slot:pie>
            </x-panel.tarjeta>

            <x-panel.aviso tipo="info" titulo="Dónde se usa">
                Desde la ficha de cada paciente, en la pestaña <strong>Documentos</strong>, puedes descargar este
                texto ya relleno con sus datos para imprimirlo y firmarlo.
            </x-panel.aviso>
        </aside>
    </form>
@endsection
