@extends('instalacion.layout')

@section('titulo', 'Tu información')

@php
    $guardado = $datos['paso3'] ?? [];
    $serviciosPrevios = old('servicios', $guardado['servicios'] ?? [
        ['titulo' => '', 'descripcion' => '', 'icono' => 'fa-solid fa-heart'],
    ]);
    $especialidadesPrevias = array_values(array_filter(old('especialidades', $guardado['especialidades'] ?? [])));
    $planes = old('planes', $guardado['planes'] ?? []);
@endphp

@section('contenido')
    <header class="cabecera">
        <h1 class="cabecera__titulo">Cuéntame sobre ti</h1>
        <p class="cabecera__descripcion">
            Con esto monto tu web. No te preocupes por dejarlo perfecto:
            todo se puede cambiar y ampliar después desde el panel.
        </p>
    </header>

    <form method="POST" action="{{ route('instalacion.guardar.3') }}" id="formulario-info">
        @csrf

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">Tu presentación</h2>
            <p class="tarjeta__descripcion">La frase grande que verá todo el mundo al entrar en tu web.</p>

            <div class="rejilla rejilla--2">
                <div class="campo campo--ancho">
                    <label class="campo__etiqueta" for="eslogan">
                        Frase gancho o eslogan <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('eslogan') campo__control--error @enderror"
                           type="text" id="eslogan" name="eslogan" required maxlength="190"
                           placeholder="Estamos preparados para escuchar tus problemas"
                           value="{{ old('eslogan', $guardado['eslogan'] ?? '') }}">
                    @error('eslogan')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="palabra_destacada">Palabra a resaltar</label>
                    <input class="campo__control" type="text" id="palabra_destacada"
                           name="palabra_destacada" maxlength="60" placeholder="problemas"
                           value="{{ old('palabra_destacada', $guardado['palabra_destacada'] ?? '') }}">
                    <p class="campo__ayuda">Se pintará subrayada dentro de la frase de arriba.</p>
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="numero_colegiado">Número de colegiada</label>
                    <input class="campo__control" type="text" id="numero_colegiado"
                           name="numero_colegiado" maxlength="60" placeholder="M-12345"
                           value="{{ old('numero_colegiado', $guardado['numero_colegiado'] ?? '') }}">
                </div>

                <div class="campo campo--ancho">
                    <label class="campo__etiqueta" for="sobre_mi">Sobre mí</label>
                    <textarea class="campo__control" id="sobre_mi" name="sobre_mi" maxlength="6000"
                              placeholder="Cuéntale a quien te lea quién eres, cómo trabajas y qué puede esperar de la terapia contigo.">{{ old('sobre_mi', $guardado['sobre_mi'] ?? '') }}</textarea>
                    <p class="campo__ayuda">Más adelante podrás darle formato con el editor de texto del panel.</p>
                </div>
            </div>
        </div>

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">¿Cómo te contactan?</h2>
            <p class="tarjeta__descripcion">Estos datos son los públicos, los que verán tus pacientes.</p>

            <div class="rejilla rejilla--2">
                <div class="campo">
                    <label class="campo__etiqueta" for="telefono_citas">
                        Teléfono para citas <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('telefono_citas') campo__control--error @enderror"
                           type="tel" id="telefono_citas" name="telefono_citas" required inputmode="numeric"
                           value="{{ old('telefono_citas', $guardado['telefono_citas'] ?? '') }}">
                    @error('telefono_citas')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="whatsapp">WhatsApp</label>
                    <input class="campo__control @error('whatsapp') campo__control--error @enderror"
                           type="tel" id="whatsapp" name="whatsapp" inputmode="numeric"
                           value="{{ old('whatsapp', $guardado['whatsapp'] ?? '') }}">
                    <p class="campo__ayuda">Si lo dejas vacío usaré el teléfono de citas.</p>
                    @error('whatsapp')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="email_citas">
                        Email para citas <span class="campo__obligatorio">*</span>
                    </label>
                    <input class="campo__control @error('email_citas') campo__control--error @enderror"
                           type="email" id="email_citas" name="email_citas" required
                           value="{{ old('email_citas', $guardado['email_citas'] ?? '') }}">
                    @error('email_citas')<p class="campo__error">{{ $message }}</p>@enderror
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="horario_atencion">Horario de atención</label>
                    <input class="campo__control" type="text" id="horario_atencion" name="horario_atencion"
                           placeholder="De lunes a viernes, de 9:00 a 18:00"
                           value="{{ old('horario_atencion', $guardado['horario_atencion'] ?? '') }}">
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="direccion">Dirección de la consulta</label>
                    <input class="campo__control" type="text" id="direccion" name="direccion"
                           placeholder="Gran Vía 23, 2º B"
                           value="{{ old('direccion', $guardado['direccion'] ?? '') }}">
                </div>

                <div class="campo">
                    <label class="campo__etiqueta" for="ciudad">Ciudad</label>
                    <input class="campo__control" type="text" id="ciudad" name="ciudad"
                           value="{{ old('ciudad', $guardado['ciudad'] ?? '') }}">
                </div>
            </div>
        </div>

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">Tus servicios principales</h2>
            <p class="tarjeta__descripcion">Añade los dos o tres con los que más trabajas. Luego podrás añadir más.</p>

            <div id="lista-servicios">
                @foreach ($serviciosPrevios as $indice => $servicio)
                    <div class="repetidor__fila" data-fila-servicio>
                        <div class="campo">
                            <label class="campo__etiqueta" for="servicio-titulo-{{ $indice }}">Nombre</label>
                            <input class="campo__control" type="text" id="servicio-titulo-{{ $indice }}"
                                   name="servicios[{{ $indice }}][titulo]" maxlength="120"
                                   placeholder="Terapia individual"
                                   value="{{ $servicio['titulo'] ?? '' }}">
                        </div>
                        <div class="campo">
                            <label class="campo__etiqueta" for="servicio-desc-{{ $indice }}">Breve descripción</label>
                            <input class="campo__control" type="text" id="servicio-desc-{{ $indice }}"
                                   name="servicios[{{ $indice }}][descripcion]" maxlength="500"
                                   placeholder="Un espacio para ti, a tu ritmo.">
                            <input type="hidden" name="servicios[{{ $indice }}][icono]"
                                   value="{{ $servicio['icono'] ?? 'fa-solid fa-heart' }}">
                        </div>
                        <button type="button" class="repetidor__quitar" data-quitar-servicio
                                aria-label="Quitar este servicio">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                @endforeach
            </div>

            <button type="button" class="boton boton--fantasma repetidor__anadir" id="anadir-servicio">
                <i class="fa-solid fa-plus"></i> Añadir otro servicio
            </button>
        </div>

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">Tus especialidades</h2>
            <p class="tarjeta__descripcion">
                Escribe una y pulsa Enter. Si no añades ninguna, dejaré una lista de ejemplo que podrás editar.
            </p>

            <div class="chips" id="chips-especialidades">
                @foreach ($especialidadesPrevias as $especialidad)
                    <span class="chip">
                        {{ $especialidad }}
                        <input type="hidden" name="especialidades[]" value="{{ $especialidad }}">
                        <button type="button" class="chip__quitar" data-quitar-chip
                                aria-label="Quitar {{ $especialidad }}">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </span>
                @endforeach
            </div>

            <div class="chips__entrada">
                <input class="campo__control" type="text" id="entrada-especialidad" maxlength="120"
                       placeholder="Terapia de ansiedad">
                <button type="button" class="boton boton--fantasma" id="anadir-especialidad">
                    <i class="fa-solid fa-plus"></i> Añadir
                </button>
            </div>
        </div>

        <div class="tarjeta">
            <h2 class="tarjeta__titulo">Planes y precios</h2>
            <p class="tarjeta__descripcion">Deja el precio vacío si prefieres no mostrarlo por ahora.</p>

            <div class="rejilla rejilla--2">
                @foreach (['online' => 'Sesión online', 'presencial' => 'Sesión presencial'] as $clave => $etiqueta)
                    <div class="campo">
                        <label class="campo__etiqueta" for="plan-{{ $clave }}-nombre">{{ $etiqueta }}</label>
                        <input class="campo__control" type="text" id="plan-{{ $clave }}-nombre"
                               name="planes[{{ $clave }}][nombre]" maxlength="120" placeholder="{{ $etiqueta }}"
                               value="{{ $planes[$clave]['nombre'] ?? '' }}">
                        <div class="rejilla rejilla--2" style="margin-top: 1rem;">
                            <input class="campo__control" type="number" step="0.01" min="0"
                                   name="planes[{{ $clave }}][precio]" placeholder="Precio en €"
                                   value="{{ $planes[$clave]['precio'] ?? '' }}"
                                   aria-label="Precio de la {{ strtolower($etiqueta) }}">
                            <input class="campo__control" type="text" maxlength="40"
                                   name="planes[{{ $clave }}][periodo]" placeholder="sesión"
                                   value="{{ $planes[$clave]['periodo'] ?? 'sesión' }}"
                                   aria-label="Periodo de la {{ strtolower($etiqueta) }}">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="acciones">
            <a class="boton boton--fantasma" href="{{ route('instalacion.paso', ['paso' => 2]) }}">
                <i class="fa-solid fa-arrow-left"></i> Atrás
            </a>
            <button type="submit" class="boton">
                Continuar <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/instalacion/paso3.js') }}"></script>
@endpush
