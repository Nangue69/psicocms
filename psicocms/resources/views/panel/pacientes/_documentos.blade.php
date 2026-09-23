{{-- Pestana «Documentos» de la ficha: consentimiento relleno y marca de firma. --}}
@php
    use App\Services\DocumentoService;

    $documentos = app(DocumentoService::class);
    $faltan = $documentos->datosQueFaltan('proteccion_datos', $paciente);
@endphp

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/documentos.css') }}">
@endpush

<div class="ficha-paciente__columnas">
    <x-panel.tarjeta titulo="Documentos para firmar" icono="fa-solid fa-file-signature">
        @foreach (DocumentoService::TIPOS as $tipo => $datos)
            <article class="documento">
                <span class="documento__icono"><i class="{{ $datos['icono'] }}" aria-hidden="true"></i></span>

                <div class="documento__textos">
                    <h3 class="documento__titulo">{{ $datos['titulo'] }}</h3>
                    <p class="tabla__secundario">{{ $datos['descripcion'] }}</p>

                    @if ($faltan)
                        <p class="documento__faltan">
                            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                            Faltan datos en su ficha ({{ implode(', ', $faltan) }}): saldrán como líneas en blanco.
                            <a href="{{ route('panel.pacientes.editar', $paciente) }}">Completar la ficha</a>
                        </p>
                    @endif
                </div>

                <x-panel.boton :href="route('panel.pacientes.documento', ['paciente' => $paciente, 'tipo' => $tipo])"
                    icono="fa-solid fa-file-pdf">
                    Descargar relleno
                </x-panel.boton>
            </article>
        @endforeach

        <x-slot:pie>
            <p class="tabla__secundario">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                El texto se edita en <a href="{{ route('panel.config.documentos') }}">Configuración › Documentos legales</a>.
            </p>
        </x-slot:pie>
    </x-panel.tarjeta>

    <div class="ficha-paciente__lateral">
        <x-panel.tarjeta titulo="Consentimiento firmado" icono="fa-regular fa-circle-check">
            <form method="POST" action="{{ route('panel.pacientes.consentimiento', $paciente) }}" novalidate class="formulario__pila">
                @csrf

                <x-panel.toggle name="consentimiento_datos" etiqueta="Ya lo ha firmado"
                    descripcion="Márcalo cuando tengas su hoja firmada."
                    :marcado="(bool) $paciente->consentimiento_datos" />

                <x-panel.campo name="fecha_consentimiento" type="date" etiqueta="Fecha de la firma"
                    :valor="$paciente->fecha_consentimiento?->toDateString()" :max="today()->toDateString()"
                    ayuda="Si la dejas vacía y lo marcas como firmado, se guarda la fecha de hoy." />

                <x-panel.boton tipo="submit" icono="fa-solid fa-check" bloque>Guardar</x-panel.boton>
            </form>
        </x-panel.tarjeta>

        <x-panel.aviso tipo="info">
            Guarda la hoja firmada escaneada en su
            <a href="{{ route('panel.pacientes.historia', $paciente) }}">historia clínica</a>: ahí queda en privado.
        </x-panel.aviso>
    </div>
</div>
