@extends('instalacion.layout')

@section('titulo', 'Tu cuenta')

@section('contenido')
    <header class="cabecera">
        <h1 class="cabecera__titulo">Crea tu cuenta de acceso</h1>
        <p class="cabecera__descripcion">
            Serás la única persona con acceso al panel. Para entrar te pediré
            <strong>los tres datos a la vez</strong>: email, teléfono y contraseña.
        </p>
    </header>

    <form method="POST" action="{{ route('instalacion.guardar.2') }}" id="formulario-cuenta">
        @csrf

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">¿Cómo te llamas?</h2>
            <p class="tarjeta__descripcion">Este nombre aparecerá también en tu web pública.</p>

            <div class="rejilla rejilla--2">
                <div class="campo">
                    <label class="campo__etiqueta" for="nombre">
                        Nombre <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('nombre') campo__control--error @enderror"
                           type="text" id="nombre" name="nombre" required autofocus
                           value="{{ old('nombre', $datos['paso2']['nombre'] ?? '') }}">
                    @error('nombre')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="apellidos">Apellidos</label>
                    <input class="campo__control @error('apellidos') campo__control--error @enderror"
                           type="text" id="apellidos" name="apellidos"
                           value="{{ old('apellidos', $datos['paso2']['apellidos'] ?? '') }}">
                    @error('apellidos')<p class="campo__error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">Datos para entrar al panel</h2>
            <p class="tarjeta__descripcion">
                Guárdalos bien: sin los tres no se puede acceder.
            </p>

            <div class="rejilla rejilla--2">
                <div class="campo">
                    <label class="campo__etiqueta" for="email">
                        Email <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('email') campo__control--error @enderror"
                           type="email" id="email" name="email" required autocomplete="username"
                           value="{{ old('email', $datos['paso2']['email'] ?? '') }}">
                    @error('email')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="telefono">
                        Teléfono <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('telefono') campo__control--error @enderror"
                           type="tel" id="telefono" name="telefono" required inputmode="numeric"
                           value="{{ old('telefono', $datos['paso2']['telefono'] ?? '') }}">
                    <p class="campo__ayuda">Solo números. Los espacios se quitan solos.</p>
                    @error('telefono')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="password">
                        Contraseña <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('password') campo__control--error @enderror"
                           type="password" id="password" name="password" required autocomplete="new-password">
                    <p class="campo__ayuda">Mínimo 8 caracteres, con letras y números.</p>
                    <div class="fuerza">
                        <div class="fuerza__barra">
                            <div class="fuerza__relleno" id="fuerza-relleno"></div>
                        </div>
                        <p class="fuerza__texto" id="fuerza-texto">Escribe una contraseña</p>
                    </div>
                    @error('password')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="password_confirmation">
                        Repite la contraseña <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control" type="password" id="password_confirmation"
                           name="password_confirmation" required autocomplete="new-password">
                    <p class="campo__ayuda" id="coincidencia"></p>
                </div>
            </div>
        </div>

        <div class="acciones">
            <a class="boton boton--fantasma" href="{{ route('instalacion.paso', ['paso' => 1]) }}">
                <i class="fa-solid fa-arrow-left"></i> Atrás
            </a>
            <button type="submit" class="boton">
                Continuar <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/instalacion/paso2.js') }}"></script>
@endpush
