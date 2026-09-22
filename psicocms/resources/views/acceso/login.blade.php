<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Acceso al panel · PsicoCMS</title>
    <link rel="stylesheet" href="{{ asset_v('css/fuentes.css') }}">
    <link rel="stylesheet" href="{{ asset_v('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/acceso.css') }}">
</head>
<body class="acceso">
<main class="acceso__contenedor">
    <section class="acceso__tarjeta" aria-labelledby="titulo-acceso">
        <header class="acceso__cabecera">
            <span class="acceso__logo"><i class="fa-solid fa-seedling"></i></span>
            <p class="acceso__marca">PsicoCMS</p>
            <h1 class="acceso__titulo" id="titulo-acceso">Accede a tu panel</h1>
            <p class="acceso__subtitulo">
                @if (ajuste('psicologa_nombre_publico'))
                    Panel privado de {{ ajuste('psicologa_nombre_publico') }}
                @else
                    Tu espacio privado de gestión
                @endif
            </p>
        </header>

        @if (session('exito'))
            <div class="acceso__aviso acceso__aviso--exito" role="status">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('exito') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="acceso__aviso acceso__aviso--atencion" role="alert">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @error('acceso')
            <div class="acceso__aviso acceso__aviso--error" role="alert"
                 @if (session('bloqueo_segundos')) data-bloqueo="{{ session('bloqueo_segundos') }}" @endif
                 id="aviso-acceso">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span id="texto-acceso">{{ $message }}</span>
            </div>
        @enderror

        <form class="acceso__formulario" method="POST" action="{{ route('acceso.entrar') }}"
              id="formulario-acceso" novalidate>
            @csrf

            <div class="acceso__campo">
                <label class="acceso__etiqueta" for="email">Email</label>
                <div class="acceso__control-envoltura">
                    <i class="fa-regular fa-envelope acceso__icono"></i>
                    <input class="acceso__control @error('email') acceso__control--error @enderror"
                           type="email" id="email" name="email" required autofocus
                           autocomplete="username" value="{{ old('email') }}"
                           placeholder="tu@email.com">
                </div>
                @error('email')<p class="acceso__error">{{ $message }}</p>@enderror
            </div>

            <div class="acceso__campo">
                <label class="acceso__etiqueta" for="telefono">Teléfono</label>
                <div class="acceso__control-envoltura">
                    <i class="fa-solid fa-phone acceso__icono"></i>
                    <input class="acceso__control @error('telefono') acceso__control--error @enderror"
                           type="tel" id="telefono" name="telefono" required inputmode="numeric"
                           autocomplete="tel" value="{{ old('telefono') }}"
                           placeholder="600 000 000">
                </div>
                @error('telefono')<p class="acceso__error">{{ $message }}</p>@enderror
            </div>

            <div class="acceso__campo">
                <label class="acceso__etiqueta" for="password">Contraseña</label>
                <div class="acceso__control-envoltura">
                    <i class="fa-solid fa-lock acceso__icono"></i>
                    <input class="acceso__control acceso__control--con-boton @error('password') acceso__control--error @enderror"
                           type="password" id="password" name="password" required
                           autocomplete="current-password" placeholder="••••••••">
                    <button type="button" class="acceso__ver" id="ver-password"
                            aria-label="Mostrar la contraseña" aria-pressed="false">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
                @error('password')<p class="acceso__error">{{ $message }}</p>@enderror
            </div>

            <label class="acceso__recordar" for="recordarme">
                <input type="checkbox" id="recordarme" name="recordarme" value="1"
                       {{ old('recordarme') ? 'checked' : '' }}>
                <span class="acceso__interruptor" aria-hidden="true"></span>
                <span>
                    Mantener la sesión iniciada
                    <span class="acceso__recordar-ayuda">
                        Si no la marcas, la sesión se cerrará al cerrar el navegador.
                        No la marques en un ordenador compartido.
                    </span>
                </span>
            </label>

            <button type="submit" class="acceso__boton" id="boton-entrar">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Entrar</span>
            </button>
        </form>

        <footer class="acceso__pie">
            <p class="acceso__nota">
                <i class="fa-solid fa-shield-halved"></i>
                Por seguridad te pedimos los tres datos a la vez.
            </p>
            <a class="acceso__volver" href="{{ route('publico.inicio') }}">
                <i class="fa-solid fa-arrow-left"></i> Volver a la web
            </a>
        </footer>
    </section>
</main>

<script src="{{ asset_v('js/acceso.js') }}"></script>
</body>
</html>
