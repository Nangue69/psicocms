@extends('panel.layouts.app')

@section('titulo', $paciente->nombre_completo)

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/pacientes.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/citas.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/citas-listado.js') }}" defer></script>
@endpush

@php
    use App\Models\Cita;
    use App\Models\Paciente;
    use App\Support\Telefono;

    $estado = Paciente::ESTADOS[$paciente->estado];
    $opcionesEstadoCita = collect(Cita::ESTADOS)->map(fn ($e) => $e['texto'])->all();
    $pestanas = [
        'datos' => ['Datos personales', 'fa-regular fa-id-card'],
        'citas' => ['Citas', 'fa-regular fa-calendar-check'],
        'historia' => ['Historia clínica', 'fa-solid fa-notes-medical'],
        'documentos' => ['Documentos', 'fa-regular fa-file-lines'],
    ];
@endphp

@section('contenido')
    <x-panel.cabecera-pagina :titulo="$paciente->nombre_completo" :subtitulo="Telefono::formatear($paciente->telefono)">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.pacientes.index')" icono="fa-solid fa-arrow-left">Volver</x-panel.boton>
            <x-panel.boton variante="secundario" :href="route('panel.citas.crear', ['paciente' => $paciente->id])" icono="fa-solid fa-calendar-plus">
                Dar cita
            </x-panel.boton>
            <x-panel.boton :href="route('panel.pacientes.editar', $paciente)" icono="fa-solid fa-pen">Editar ficha</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <section class="ficha-paciente">
        <header class="ficha-paciente__cabecera">
            <span class="avatar avatar--grande">{{ $paciente->iniciales }}</span>

            <div class="ficha-paciente__identidad">
                <h2 class="ficha-paciente__nombre">{{ $paciente->nombre_completo }}</h2>
                <div class="ficha-paciente__etiquetas">
                    <x-panel.badge :tipo="$estado['badge']" :icono="$estado['icono']">{{ $estado['texto'] }}</x-panel.badge>
                    @if ($paciente->modalidad_habitual)
                        <x-panel.badge-modalidad :modalidad="$paciente->modalidad_habitual" />
                    @endif
                    @if ($paciente->edad !== null)
                        <span class="ficha-paciente__dato">{{ $paciente->edad }} años</span>
                    @endif
                    <span class="ficha-paciente__dato">{{ $paciente->citas_count }} {{ $paciente->citas_count === 1 ? 'cita' : 'citas' }}</span>
                </div>

                <ul class="ficha-paciente__contactos">
                    <li>
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <a href="{{ 'tel:'.Telefono::paraEnlace($paciente->telefono) }}">{{ Telefono::formatear($paciente->telefono) }}</a>
                    </li>
                    <li>
                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        @if ($paciente->email)
                            <a href="{{ 'mailto:'.$paciente->email }}">{{ $paciente->email }}</a>
                        @else
                            <span class="ficha-paciente__sin-dato">Sin email</span>
                            <a href="{{ route('panel.pacientes.editar', $paciente) }}">Añadir</a>
                        @endif
                    </li>
                    @if ($paciente->dni)
                        <li>
                            <i class="fa-regular fa-address-card" aria-hidden="true"></i>
                            {{ $paciente->dni }}
                        </li>
                    @endif
                </ul>
            </div>

            <div class="ficha-paciente__contacto">
                <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-solid fa-phone"
                    :href="'tel:'.Telefono::paraEnlace($paciente->telefono)">Llamar</x-panel.boton>
                <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-brands fa-whatsapp"
                    :href="'https://wa.me/'.Telefono::paraWhatsapp($paciente->telefono)" target="_blank" rel="noopener">WhatsApp</x-panel.boton>
                @if ($paciente->email)
                    <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-regular fa-envelope"
                        :href="'mailto:'.$paciente->email">Email</x-panel.boton>
                @endif
            </div>
        </header>

        <nav class="pestanas pestanas--ficha" aria-label="Secciones de la ficha">
            @foreach ($pestanas as $clave => [$texto, $icono])
                @php
                    $url = $clave === 'historia'
                        ? route('panel.pacientes.historia', $paciente)
                        : route('panel.pacientes.ver', ['paciente' => $paciente, 'pestana' => $clave]);
                @endphp
                <a href="{{ $url }}"
                   @class(['pestanas__enlace', 'pestanas__enlace--activa' => $pestana === $clave])
                   @if ($pestana === $clave) aria-current="page" @endif>
                    <i class="{{ $icono }}" aria-hidden="true"></i>
                    {{ $texto }}
                    @if ($clave === 'citas' && $paciente->citas_count)
                        <span class="pestanas__numero">{{ $paciente->citas_count }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        @if ($pestana === 'datos')
            <div class="ficha-paciente__columnas">
                <x-panel.tarjeta titulo="Datos personales" icono="fa-regular fa-id-card">
                    <dl class="datos">
                        <div class="datos__fila">
                            <dt>Teléfono</dt>
                            <dd>{{ Telefono::formatear($paciente->telefono) }}</dd>
                        </div>
                        <div class="datos__fila">
                            <dt>Email</dt>
                            <dd>
                                @if ($paciente->email)
                                    <a href="{{ 'mailto:'.$paciente->email }}">{{ $paciente->email }}</a>
                                @else
                                    —
                                @endif
                            </dd>
                        </div>
                        <div class="datos__fila">
                            <dt>Fecha de nacimiento</dt>
                            <dd>
                                {{ $paciente->fecha_nacimiento ? $paciente->fecha_nacimiento->translatedFormat('j \d\e F \d\e Y') : '—' }}
                                @if ($paciente->edad !== null)
                                    <span class="tabla__secundario">({{ $paciente->edad }} años)</span>
                                @endif
                            </dd>
                        </div>
                        <div class="datos__fila">
                            <dt>Género</dt>
                            <dd>{{ Paciente::GENEROS[$paciente->genero] ?? '—' }}</dd>
                        </div>
                        <div class="datos__fila">
                            <dt>DNI o NIE</dt>
                            <dd>{{ $paciente->dni ?: '—' }}</dd>
                        </div>
                        <div class="datos__fila">
                            <dt>Dirección</dt>
                            <dd>{{ trim($paciente->direccion.' '.$paciente->ciudad) ?: '—' }}</dd>
                        </div>
                        <div class="datos__fila">
                            <dt>En tu lista desde</dt>
                            <dd>{{ $paciente->created_at->translatedFormat('j \d\e F \d\e Y') }}</dd>
                        </div>
                    </dl>
                </x-panel.tarjeta>

                <div class="ficha-paciente__lateral">
                    <x-panel.tarjeta titulo="Seguimiento" icono="fa-regular fa-clipboard">
                        <dl class="datos">
                            <div class="datos__fila">
                                <dt>Motivo de consulta</dt>
                                <dd class="datos__texto">{{ $paciente->motivo_principal ?: '—' }}</dd>
                            </div>
                            <div class="datos__fila">
                                <dt>Notas</dt>
                                <dd class="datos__texto">{{ $paciente->notas ?: '—' }}</dd>
                            </div>
                            <div class="datos__fila">
                                <dt>Próxima cita</dt>
                                <dd>
                                    @if ($proxima)
                                        <a href="{{ route('panel.citas.ver', $proxima) }}">
                                            {{ $proxima->fecha->translatedFormat('l j \d\e F') }} a las {{ $proxima->inicio }}
                                        </a>
                                    @else
                                        Sin programar
                                    @endif
                                </dd>
                            </div>
                            <div class="datos__fila">
                                <dt>Última cita</dt>
                                <dd>
                                    @if ($ultima)
                                        <a href="{{ route('panel.citas.ver', $ultima) }}">{{ $ultima->fecha->translatedFormat('j \d\e F \d\e Y') }}</a>
                                    @else
                                        Todavía ninguna
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </x-panel.tarjeta>

                    <x-panel.tarjeta titulo="Protección de datos" icono="fa-solid fa-file-signature">
                        @if ($paciente->consentimiento_datos)
                            <p class="consentimiento-estado consentimiento-estado--firmado">
                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                Consentimiento firmado
                                @if ($paciente->fecha_consentimiento)
                                    el {{ $paciente->fecha_consentimiento->translatedFormat('j \d\e F \d\e Y') }}
                                @endif
                            </p>
                        @else
                            <p class="consentimiento-estado">
                                <i class="fa-regular fa-circle" aria-hidden="true"></i>
                                Todavía no has marcado su consentimiento.
                            </p>
                        @endif
                        <p class="campo__ayuda">El documento para descargar y firmar llega en una fase posterior.</p>
                    </x-panel.tarjeta>

                    <x-panel.tarjeta>
                        <form method="POST" action="{{ route('panel.pacientes.eliminar', $paciente) }}"
                              data-confirmar="¿Seguro que quieres eliminar la ficha de {{ $paciente->nombre_completo }}? Sus citas y su historia clínica dejarán de verse, pero no se borran: podrás recuperar la ficha desde «Eliminadas»."
                              data-confirmar-titulo="Eliminar ficha" data-confirmar-boton="Sí, eliminar">
                            @csrf
                            @method('DELETE')
                            <x-panel.boton tipo="submit" variante="peligro" icono="fa-solid fa-trash-can" bloque>Eliminar ficha</x-panel.boton>
                        </form>
                    </x-panel.tarjeta>
                </div>
            </div>
        @elseif ($pestana === 'citas')
            <x-panel.tarjeta sin-relleno>
                <x-slot:acciones>
                    <x-panel.boton tamano="pequeno" :href="route('panel.citas.crear', ['paciente' => $paciente->id])" icono="fa-solid fa-plus">
                        Nueva cita
                    </x-panel.boton>
                </x-slot:acciones>

                @if ($citas->isEmpty())
                    <x-panel.estado-vacio icono="fa-regular fa-calendar" titulo="Todavía no tiene citas"
                        texto="Cuando reserve desde tu web o le des una cita a mano, aparecerá aquí.">
                        <x-panel.boton :href="route('panel.citas.crear', ['paciente' => $paciente->id])" icono="fa-solid fa-plus">
                            Dar su primera cita
                        </x-panel.boton>
                    </x-panel.estado-vacio>
                @else
                    <x-panel.tabla descripcion="Citas de {{ $paciente->nombre_completo }}">
                        <x-slot:cabecera>
                            <th scope="col">Fecha y hora</th>
                            <th scope="col">Modalidad</th>
                            <th scope="col">Motivo</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="tabla__celda-acciones">Acciones</th>
                        </x-slot:cabecera>

                        @foreach ($citas as $cita)
                            <tr @class(['citas__fila--cancelada' => $cita->estado === 'cancelada'])>
                                <td>
                                    <a class="citas__fecha" href="{{ route('panel.citas.ver', $cita) }}">
                                        <span class="citas__dia">{{ ucfirst($cita->fecha->translatedFormat('D j M Y')) }}</span>
                                        <span class="tabla__secundario">{{ $cita->inicio }} – {{ $cita->fin }}</span>
                                    </a>
                                </td>
                                <td><x-panel.badge-modalidad :modalidad="$cita->modalidad" /></td>
                                <td>{{ $cita->motivo ? \Illuminate\Support\Str::limit($cita->motivo, 60) : '—' }}</td>
                                <td>
                                    <label class="solo-lectores" for="estado-{{ $cita->id }}">Estado de la cita del {{ $cita->fecha->translatedFormat('j \d\e F') }}</label>
                                    <select id="estado-{{ $cita->id }}" class="selector-estado selector-estado--{{ $cita->estado }}"
                                            data-cambiar-estado="{{ route('panel.citas.estado', $cita) }}" data-estado-actual="{{ $cita->estado }}">
                                        @foreach ($opcionesEstadoCita as $valor => $texto)
                                            <option value="{{ $valor }}" @selected($cita->estado === $valor)>{{ $texto }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="tabla__celda-acciones">
                                    <span class="tabla__acciones">
                                        <x-panel.boton variante="texto" solo-icono icono="fa-regular fa-eye" :href="route('panel.citas.ver', $cita)"
                                            aria-label="Ver la cita" title="Ver" />
                                        <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.citas.editar', $cita)"
                                            aria-label="Editar la cita" title="Editar" />
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </x-panel.tabla>
                @endif

                @if ($citas->total() > 0)
                    <x-slot:pie>
                        <x-panel.paginacion :paginador="$citas" elemento="citas" />
                    </x-slot:pie>
                @endif
            </x-panel.tarjeta>
        @elseif ($pestana === 'historia')
            @include('panel.historias._linea-tiempo')
        @else
            @include('panel.pacientes._documentos')
        @endif
    </section>
@endsection
