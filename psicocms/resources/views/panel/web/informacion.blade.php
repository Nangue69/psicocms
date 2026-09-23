@extends('panel.layouts.app')

@section('titulo', 'Información pública')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/web.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/formulario-ajax.js') }}" defer></script>
@endpush

@php
    use App\Http\Controllers\Panel\InformacionController;

    $valor = fn (string $clave, string $porDefecto = '') => old($clave, $ajustes[$clave] ?? $porDefecto);
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Información pública"
        subtitulo="Lo que se ve en tu web: quién eres, cómo contactarte y cómo apareces en Google.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" href="{{ url('/') }}" target="_blank" rel="noopener" icono="fa-solid fa-arrow-up-right-from-square">
                Ver mi web
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <nav class="pestanas" aria-label="Apartados de la información pública">
        @foreach (InformacionController::PESTANAS as $clave => $datos)
            <a href="{{ route('panel.web.informacion', ['pestana' => $clave]) }}"
               @class(['pestanas__enlace', 'pestanas__enlace--activa' => $pestana === $clave])
               @if ($pestana === $clave) aria-current="page" @endif>
                <i class="{{ $datos['icono'] }}" aria-hidden="true"></i>
                {{ $datos['titulo'] }}
            </a>
        @endforeach
    </nav>

    @if ($pestana === 'identidad')
        <form method="POST" action="{{ route('panel.web.informacion.guardar', 'identidad') }}"
              enctype="multipart/form-data" novalidate class="formulario" data-formulario-ajax>
            @csrf
            @method('PUT')

            <div class="web__columnas">
                <x-panel.tarjeta titulo="Quién eres" icono="fa-regular fa-id-card">
                    <div class="formulario__pila">
                        <x-panel.campo name="psicologa_nombre_publico" etiqueta="Nombre con el que apareces" obligatorio
                            :valor="$valor('psicologa_nombre_publico')" maxlength="120"
                            ayuda="Como quieres que te vean tus pacientes, con o sin apellidos." />

                        <x-panel.campo name="eslogan" etiqueta="Frase de bienvenida" obligatorio :valor="$valor('eslogan')"
                            maxlength="190" ayuda="La frase grande de la portada." />

                        <x-panel.campo name="palabra_destacada" etiqueta="Palabra destacada de esa frase"
                            :valor="$valor('palabra_destacada')" maxlength="60"
                            ayuda="Se pinta en color dentro de la frase. Déjala vacía si no quieres destacar ninguna." />

                        <x-panel.campo name="descripcion_corta" etiqueta="Descripción corta" :valor="$valor('descripcion_corta')"
                            maxlength="190" ayuda="Una línea que resume lo que haces. Aparece bajo tu nombre." />

                        <x-panel.campo name="numero_colegiado" etiqueta="Número de colegiada" :valor="$valor('numero_colegiado')"
                            maxlength="40" ayuda="Aparece en tu web y en los documentos que firmas." />
                    </div>
                </x-panel.tarjeta>

                <x-panel.tarjeta titulo="Tu foto principal" icono="fa-regular fa-image"
                    subtitulo="La que se ve en la portada y en «sobre mí».">
                    <x-panel.subida-imagen name="foto" etiqueta="Foto" :actual="$foto"
                        ayuda="Mejor una foto vertical con el fondo recortado (PNG). JPG, PNG o WEBP de hasta 4 MB." />
                </x-panel.tarjeta>
            </div>

            <div class="formulario__acciones">
                <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar cambios</x-panel.boton>
            </div>
        </form>
    @elseif ($pestana === 'contacto')
        <form method="POST" action="{{ route('panel.web.informacion.guardar', 'contacto') }}"
              novalidate class="formulario" data-formulario-ajax>
            @csrf
            @method('PUT')

            <x-panel.tarjeta titulo="Cómo te contactan" icono="fa-solid fa-phone"
                subtitulo="Estos datos alimentan los botones de llamar, WhatsApp y email de toda tu web.">
                <div class="formulario__rejilla">
                    <x-panel.campo name="telefono_citas" etiqueta="Teléfono para citas" type="tel" icono="fa-solid fa-phone"
                        :valor="$valor('telefono_citas')" inputmode="numeric" ayuda="Solo números." />
                    <x-panel.campo name="whatsapp" etiqueta="WhatsApp" type="tel" icono="fa-brands fa-whatsapp"
                        :valor="$valor('whatsapp')" inputmode="numeric" ayuda="Si lo dejas vacío, no se muestra el botón." />
                    <x-panel.campo name="email_citas" etiqueta="Email para citas" type="email" icono="fa-regular fa-envelope"
                        :valor="$valor('email_citas')" maxlength="190" />
                    <x-panel.campo name="horario_atencion" etiqueta="Horario de atención" :valor="$valor('horario_atencion')"
                        maxlength="190" ayuda="Por ejemplo: De lunes a viernes, de 9:00 a 18:00." />
                </div>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Dónde está tu consulta" icono="fa-solid fa-location-dot">
                <div class="formulario__rejilla">
                    <x-panel.campo name="direccion" etiqueta="Dirección" :valor="$valor('direccion')" maxlength="190" />
                    <x-panel.campo name="ciudad" etiqueta="Ciudad" :valor="$valor('ciudad')" maxlength="120" />
                    <x-panel.campo name="codigo_postal" etiqueta="Código postal" :valor="$valor('codigo_postal')" maxlength="10" />
                    <div class="formulario__ancho">
                        <x-panel.campo name="mapa_url" etiqueta="Enlace del mapa" :valor="$valor('mapa_url')" maxlength="2000"
                            ayuda="Busca tu consulta en Google Maps, pulsa «Compartir» y pega aquí el enlace." />
                    </div>
                </div>
            </x-panel.tarjeta>

            <div class="formulario__acciones">
                <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar cambios</x-panel.boton>
            </div>
        </form>
    @elseif ($pestana === 'sobre-mi')
        <form method="POST" action="{{ route('panel.web.informacion.guardar', 'sobre-mi') }}"
              novalidate class="formulario" data-formulario-ajax>
            @csrf
            @method('PUT')

            <x-panel.tarjeta titulo="Tu presentación" icono="fa-regular fa-user"
                subtitulo="El texto que lee quien quiere saber quién eres antes de escribirte.">
                <div class="formulario__pila">
                    <x-panel.editor name="sobre_mi" etiqueta="Sobre mí" :valor="$valor('sobre_mi')" :alto="360"
                        placeholder="Cuéntate como se lo contarías a alguien en la primera sesión: quién eres, cómo trabajas y qué puede esperar de ti." />

                    <x-panel.campo name="anios_experiencia" etiqueta="Años de experiencia" type="number"
                        :valor="$valor('anios_experiencia')" min="0" max="80" step="1"
                        ayuda="Se usa en el contador de tu web." />
                </div>
            </x-panel.tarjeta>

            <div class="web__columnas">
                <x-panel.tarjeta titulo="Formación" icono="fa-solid fa-graduation-cap">
                    <x-panel.editor name="formacion" etiqueta="Tu formación" :valor="$valor('formacion')" :alto="260"
                        placeholder="Carrera, másteres, cursos y todo lo que quieras contar. Una línea por cada cosa queda muy bien." />
                </x-panel.tarjeta>

                <x-panel.tarjeta titulo="Enfoque terapéutico" icono="fa-solid fa-compass">
                    <x-panel.editor name="enfoque_terapeutico" etiqueta="Cómo trabajas" :valor="$valor('enfoque_terapeutico')" :alto="260"
                        placeholder="Tu corriente o tu forma de trabajar, explicada en lenguaje llano." />
                </x-panel.tarjeta>
            </div>

            <div class="formulario__acciones">
                <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar cambios</x-panel.boton>
            </div>
        </form>
    @else
        <form method="POST" action="{{ route('panel.web.informacion.guardar', 'seo') }}"
              novalidate class="formulario" data-formulario-ajax>
            @csrf
            @method('PUT')

            <div class="web__columnas">
                <x-panel.tarjeta titulo="Cómo apareces en Google" icono="fa-brands fa-google">
                    <div class="formulario__pila">
                        <x-panel.campo name="seo_titulo" etiqueta="Título" :valor="$valor('seo_titulo')" maxlength="70"
                            :placeholder="$valor('psicologa_nombre_publico').' · Psicología'"
                            ayuda="Si lo dejas vacío se usa tu nombre. Lo ideal son 60 caracteres." />

                        <x-panel.campo name="seo_descripcion" etiqueta="Descripción" type="textarea" rows="3"
                            :valor="$valor('seo_descripcion')" maxlength="170"
                            ayuda="El párrafo que se lee debajo del título en los resultados. Unos 155 caracteres." />

                        <x-panel.campo name="seo_google_verificacion" etiqueta="Código de verificación de Google"
                            :valor="$valor('seo_google_verificacion')" maxlength="190"
                            ayuda="Opcional. Solo si vas a usar Google Search Console; te lo da Google." />
                    </div>
                </x-panel.tarjeta>

                <div class="web__lateral">
                    <x-panel.tarjeta titulo="Visibilidad" icono="fa-solid fa-eye">
                        <x-panel.select name="seo_robots" etiqueta="¿Quieres salir en los buscadores?"
                            :opciones="['indexar' => 'Sí, que Google me encuentre', 'no_indexar' => 'No, mantener mi web fuera de Google']"
                            :seleccionado="$valor('seo_robots', 'indexar')"
                            ayuda="Si eliges que no, tu web seguirá funcionando pero pedirá a los buscadores que no la muestren." />
                    </x-panel.tarjeta>

                    <x-panel.aviso tipo="info" titulo="La imagen para redes">
                        La imagen que se ve al compartir tu web en WhatsApp o redes se elige en
                        <strong>Gestión web › Imágenes</strong>, en una fase posterior.
                    </x-panel.aviso>
                </div>
            </div>

            <div class="formulario__acciones">
                <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar cambios</x-panel.boton>
            </div>
        </form>
    @endif
@endsection
