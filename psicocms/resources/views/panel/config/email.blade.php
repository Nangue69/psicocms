@extends('panel.layouts.app')

@section('titulo', 'Email y notificaciones')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/email.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Email y notificaciones"
        subtitulo="Recibe un aviso en tu correo cada vez que alguien reserve una cita desde tu web." />

    @if ($listo)
        <x-panel.aviso tipo="exito" titulo="Todo listo" class="email__estado">
            Los avisos se enviarán a <strong>{{ $destinatario }}</strong>.
        </x-panel.aviso>
    @else
        <x-panel.aviso tipo="atencion" titulo="Todavía sin configurar" class="email__estado">
            Mientras no lo configures, las reservas se seguirán guardando en tu panel con normalidad;
            simplemente no recibirás el aviso por correo.
        </x-panel.aviso>
    @endif

    <div class="email">
        <form method="POST" action="{{ route('panel.config.email.guardar') }}" class="email__formulario">
            @csrf
            @method('PUT')

            <x-panel.tarjeta titulo="Tu cuenta de Gmail" icono="fa-regular fa-envelope">
                <x-panel.toggle name="smtp_activo" etiqueta="Enviarme avisos por correo"
                    descripcion="Si lo apagas, no se envía ningún correo."
                    :marcado="(bool) ($ajustes['smtp_activo'] ?? false)" />

                <div class="email__campos">
                    <x-panel.campo name="smtp_usuario" etiqueta="Tu dirección de Gmail" type="email"
                        :valor="$ajustes['smtp_usuario'] ?? ''" placeholder="tunombre@gmail.com"
                        ayuda="Desde esta dirección se envían los avisos, y a ella llegan." />

                    <div class="campo">
                        <label class="campo__etiqueta" for="campo-smtp_password">
                            Contraseña de aplicación
                        </label>
                        <input type="password" class="campo__control @error('smtp_password') campo__control--error @enderror"
                               id="campo-smtp_password" name="smtp_password" autocomplete="new-password"
                               placeholder="{{ $tienePassword ? '••••••••••••••••  (ya guardada)' : 'dieciséis letras, sin espacios' }}">
                        <p class="campo__ayuda">
                            {{ $tienePassword
                                ? 'Déjala en blanco para conservar la que ya tienes guardada.'
                                : 'No es la contraseña de tu correo: es una clave especial que genera Google (te explico cómo abajo).' }}
                        </p>
                        @error('smtp_password')
                            <p class="campo__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <x-panel.campo name="smtp_remitente_nombre" etiqueta="Nombre que aparece como remitente"
                        :valor="$ajustes['smtp_remitente_nombre'] ?? ''"
                        placeholder="{{ $ajustes['psicologa_nombre_publico'] ?? 'Tu nombre' }}"
                        ayuda="Opcional. Si lo dejas en blanco se usa tu nombre público." />

                    <x-panel.campo name="email_notificaciones" etiqueta="Enviar los avisos a otra dirección" type="email"
                        :valor="$ajustes['email_notificaciones'] ?? ''"
                        placeholder="{{ $ajustes['smtp_usuario'] ?? 'tunombre@gmail.com' }}"
                        ayuda="Opcional. Déjalo en blanco para recibirlos en tu propio Gmail." />
                </div>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Qué quieres que te avise" icono="fa-regular fa-bell">
                <x-panel.toggle name="notificar_nueva_cita" etiqueta="Nueva cita reservada desde la web"
                    descripcion="Recibirás el nombre, el teléfono, la fecha y el motivo de la consulta."
                    :marcado="(bool) ($ajustes['notificar_nueva_cita'] ?? true)" />
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Datos del servidor" icono="fa-solid fa-server"
                subtitulo="Ya vienen puestos los de Gmail. Cámbialos solo si usas otro proveedor.">
                <div class="email__servidor">
                    <x-panel.campo name="smtp_host" etiqueta="Servidor"
                        :valor="$ajustes['smtp_host'] ?? 'smtp.gmail.com'" />

                    <x-panel.campo name="smtp_puerto" etiqueta="Puerto" type="number"
                        :valor="$ajustes['smtp_puerto'] ?? '587'" />

                    <x-panel.select name="smtp_cifrado" etiqueta="Seguridad"
                        :opciones="['tls' => 'TLS (recomendado)', 'ssl' => 'SSL']"
                        :seleccionado="$ajustes['smtp_cifrado'] ?? 'tls'" />
                </div>
            </x-panel.tarjeta>

            <div class="email__acciones">
                <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar</x-panel.boton>
            </div>
        </form>

        <aside class="email__lateral">
            <x-panel.tarjeta titulo="Probar el envío" icono="fa-solid fa-paper-plane">
                <p class="email__texto">
                    Te mandamos un correo de prueba a
                    <strong>{{ $destinatario ?: 'tu dirección' }}</strong> para comprobar que todo funciona.
                    Guarda los cambios antes de probar.
                </p>

                <form method="POST" action="{{ route('panel.config.email.probar') }}">
                    @csrf
                    <x-panel.boton tipo="submit" variante="secundario" bloque icono="fa-solid fa-paper-plane"
                        :desactivado="! $destinatario">Enviar email de prueba</x-panel.boton>
                </form>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="¿Cómo consigo la contraseña de aplicación?" icono="fa-regular fa-circle-question">
                <p class="email__texto">
                    Google no deja que otros programas usen la contraseña normal de tu correo. En su lugar
                    te da una clave distinta, solo para esto, que puedes anular cuando quieras.
                </p>

                <details class="tutorial">
                    <summary class="tutorial__titulo">Verlo paso a paso</summary>

                    <ol class="tutorial__pasos">
                        <li>
                            Entra en tu cuenta de Google desde
                            <a href="https://myaccount.google.com/security" target="_blank" rel="noopener noreferrer">
                                myaccount.google.com/security</a>.
                        </li>
                        <li>
                            Activa la <strong>verificación en dos pasos</strong> si no la tienes. Google te pedirá
                            tu móvil. Sin esto, el siguiente paso no aparece.
                        </li>
                        <li>
                            Vuelve a esa misma pantalla y busca <strong>«Contraseñas de aplicaciones»</strong>
                            (puedes escribirlo en el buscador de arriba de la página).
                        </li>
                        <li>
                            Crea una nueva y ponle un nombre que reconozcas, por ejemplo <em>Mi web</em>.
                        </li>
                        <li>
                            Google te enseña <strong>16 letras</strong> en cuatro bloques. Cópialas y pégalas
                            arriba, en «Contraseña de aplicación». Puedes escribirlas con o sin espacios.
                        </li>
                        <li>
                            Guarda y pulsa <strong>Enviar email de prueba</strong>. Si te llega, ya está.
                        </li>
                    </ol>

                    <p class="tutorial__nota">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        Esa clave se guarda cifrada y solo sirve para enviar correo. Si algún día quieres
                        retirarla, bórrala desde tu cuenta de Google y deja de funcionar al momento.
                    </p>
                </details>
            </x-panel.tarjeta>
        </aside>
    </div>
@endsection
