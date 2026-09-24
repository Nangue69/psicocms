@extends('panel.layouts.app')

@section('titulo', 'Mi perfil')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/perfil.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Mi perfil"
        subtitulo="Tus datos privados: los de acceso al panel y tu foto. Esto no se ve en tu web." />

    <div class="perfil">
        <form method="POST" action="{{ route('panel.perfil.guardar') }}" enctype="multipart/form-data"
              class="perfil__formulario">
            @csrf
            @method('PUT')

            <x-panel.tarjeta titulo="Tus datos" icono="fa-regular fa-user">
                <div class="perfil__campos">
                    <x-panel.campo name="nombre" etiqueta="Nombre" :valor="$psicologa->nombre" obligatorio />
                    <x-panel.campo name="apellidos" etiqueta="Apellidos" :valor="$psicologa->apellidos" />
                </div>

                <x-panel.aviso tipo="info" titulo="Con estos tres datos entras al panel" class="perfil__aviso">
                    Para iniciar sesión necesitas tu email, tu teléfono y tu contraseña. Si cambias alguno,
                    recuerda usar el nuevo la próxima vez.
                </x-panel.aviso>

                <div class="perfil__campos">
                    <x-panel.campo name="email" etiqueta="Email privado" type="email"
                        :valor="$psicologa->email" icono="fa-regular fa-envelope" obligatorio
                        ayuda="No es el email de citas que aparece en tu web." />

                    <x-panel.campo name="telefono" etiqueta="Teléfono privado" type="tel"
                        :valor="$psicologa->telefono" icono="fa-solid fa-phone" obligatorio
                        inputmode="numeric"
                        ayuda="Solo números. No es el teléfono de citas de tu web." />
                </div>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Tu foto" icono="fa-regular fa-image"
                subtitulo="Es la que se ve arriba a la derecha del panel. Se recorta en cuadrado.">
                <x-panel.subida-imagen name="avatar" etiqueta="Foto de perfil" :actual="$avatar"
                    ayuda="JPG, PNG o WEBP. Máximo 4 MB.">
                    @if ($avatar)
                        <label class="perfil__quitar">
                            <input type="checkbox" name="quitar_avatar" value="1">
                            Quitar la foto y volver a mis iniciales
                        </label>
                    @endif
                </x-panel.subida-imagen>
            </x-panel.tarjeta>

            <div class="perfil__acciones">
                <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar cambios</x-panel.boton>
            </div>
        </form>

        <aside class="perfil__lateral">
            <x-panel.tarjeta titulo="Cambiar la contraseña" icono="fa-solid fa-key">
                <form method="POST" action="{{ route('panel.perfil.password') }}" class="perfil__password">
                    @csrf
                    @method('PUT')

                    <x-panel.campo name="password_actual" etiqueta="Contraseña actual" type="password"
                        autocomplete="current-password" obligatorio />

                    <x-panel.campo name="password" etiqueta="Contraseña nueva" type="password"
                        autocomplete="new-password" obligatorio
                        ayuda="Al menos 8 caracteres, con letras y números." />

                    <x-panel.campo name="password_confirmation" etiqueta="Repite la contraseña nueva"
                        type="password" autocomplete="new-password" obligatorio />

                    <x-panel.boton tipo="submit" variante="secundario" bloque icono="fa-solid fa-key">
                        Cambiar contraseña
                    </x-panel.boton>
                </form>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Tu cuenta" icono="fa-regular fa-circle-user">
                <ul class="perfil__datos">
                    <li>
                        <span>Eres la única persona con acceso</span>
                        <strong>No hay más usuarios ni registro</strong>
                    </li>
                    <li>
                        <span>Panel creado el</span>
                        <strong>{{ $psicologa->created_at?->translatedFormat('j \d\e F \d\e Y') ?? '—' }}</strong>
                    </li>
                </ul>
            </x-panel.tarjeta>
        </aside>
    </div>
@endsection
