@extends('instalacion.layout')

@section('titulo', 'Base de datos')

@section('contenido')
    <header class="cabecera">
        <h1 class="cabecera__titulo">Conectemos la base de datos</h1>
        <p class="cabecera__descripcion">
            Aquí se guardará todo: tus citas, tus pacientes y el contenido de tu web.
            Si no sabes qué poner, deja los valores que ya vienen escritos y prueba la conexión.
        </p>
    </header>

    @if (! $envEscribible)
        <div class="aviso aviso--atencion">
            <i class="fa-solid fa-triangle-exclamation aviso__icono"></i>
            <div>
                <strong>El archivo <code>.env</code> no se puede modificar.</strong>
                Revisa los permisos de la carpeta del proyecto. Si no puedes cambiarlos,
                tendrás que pegar la configuración a mano.
            </div>
        </div>
    @endif

    @if (session('env_manual'))
        <div class="aviso aviso--atencion">
            <i class="fa-solid fa-file-pen aviso__icono"></i>
            <div>
                <strong>Copia esto dentro de tu archivo <code>.env</code></strong> y vuelve a pulsar continuar:
                <div class="aviso__bloque">{{ session('env_manual') }}</div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('instalacion.guardar.1') }}" id="formulario-bd"
          data-url-prueba="{{ route('instalacion.probar') }}">
        @csrf

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">Datos de conexión</h2>
            <p class="tarjeta__descripcion">
                Son los datos de tu servidor MySQL o MariaDB.
            </p>

            <div class="rejilla rejilla--2">
                <div class="campo">
                    <label class="campo__etiqueta" for="db_host">
                        Servidor <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('db_host') campo__control--error @enderror"
                           type="text" id="db_host" name="db_host" required
                           value="{{ old('db_host', $datos['paso1']['db_host'] ?? '127.0.0.1') }}">
                    <p class="campo__ayuda">Normalmente <code>127.0.0.1</code> o <code>localhost</code>.</p>
                    @error('db_host')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="db_port">
                        Puerto <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('db_port') campo__control--error @enderror"
                           type="number" id="db_port" name="db_port" required min="1" max="65535"
                           value="{{ old('db_port', $datos['paso1']['db_port'] ?? 3306) }}">
                    <p class="campo__ayuda">El puerto habitual es el <code>3306</code>.</p>
                    @error('db_port')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="db_username">
                        Usuario <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('db_username') campo__control--error @enderror"
                           type="text" id="db_username" name="db_username" required autocomplete="off"
                           value="{{ old('db_username', $datos['paso1']['db_username'] ?? 'root') }}">
                    @error('db_username')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="db_password">Contraseña</label>
                    <input class="campo__control @error('db_password') campo__control--error @enderror"
                           type="password" id="db_password" name="db_password" autocomplete="off"
                           value="{{ old('db_password', $datos['paso1']['db_password'] ?? '') }}">
                    <p class="campo__ayuda">Déjala vacía si tu usuario no tiene contraseña.</p>
                    @error('db_password')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo campo--ancho">
                    <label class="campo__etiqueta" for="db_database">
                        Nombre de la base de datos <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('db_database') campo__control--error @enderror"
                           type="text" id="db_database" name="db_database" required
                           value="{{ old('db_database', $datos['paso1']['db_database'] ?? 'psicocms') }}">
                    <p class="campo__ayuda">Si no existe, la creo yo. Solo letras, números y guiones bajos.</p>
                    @error('db_database')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                @php
                    $mostrarVaciar = session('bd_con_tablas') || $errors->has('vaciar_bd') || old('vaciar_bd');
                @endphp
                <div class="aviso aviso--atencion" style="grid-column: 1 / -1;" id="bloque-vaciar" @unless ($mostrarVaciar) hidden @endunless>
                    <i class="fa-solid fa-triangle-exclamation aviso__icono"></i>
                    <div>
                        <label class="casilla" for="vaciar_bd">
                            <input type="checkbox" id="vaciar_bd" name="vaciar_bd" value="1"
                                   {{ old('vaciar_bd') ? 'checked' : '' }}>
                            <span>
                                <strong>Vaciar la base de datos antes de instalar.</strong>
                                Ya tiene tablas, probablemente de un intento anterior que no terminó.
                                Se borrarán todas. Si esa base de datos la usa otra aplicación,
                                no marques esto y escribe otro nombre.
                            </span>
                        </label>
                        @error('vaciar_bd')<p class="campo__error" style="margin-top:0.8rem">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="acciones acciones--fin">
                <button type="button" class="boton boton--fantasma" id="probar-conexion">
                    <i class="fa-solid fa-plug"></i> Probar conexión
                </button>
            </div>

            <div class="aviso resultado" id="resultado-conexion" role="status" aria-live="polite">
                <i class="aviso__icono" id="resultado-icono"></i>
                <div id="resultado-texto"></div>
            </div>
        </div>

        <div class="acciones acciones--fin">
            <button type="submit" class="boton" id="boton-continuar">
                Crear la base de datos y continuar <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/instalacion/paso1.js') }}"></script>
@endpush
