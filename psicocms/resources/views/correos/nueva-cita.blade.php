@extends('correos._base')

@section('asunto', 'Nueva cita reservada')
@section('titulo', 'Tienes una cita nueva')

@section('cuerpo')
    <p style="margin: 0 0 18px;">
        <strong>{{ $cita->paciente?->nombre_completo }}</strong> acaba de reservar desde tu web.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0" width="100%"
           style="margin-bottom: 18px; border: 1px solid #e3e9f0; border-radius: 8px;">
        @foreach ([
            'Cuándo' => ucfirst($cita->fecha->translatedFormat('l j \d\e F \d\e Y')).' a las '.$cita->inicio,
            'Modalidad' => $cita->modalidad === 'online' ? 'Sesión online' : 'En consulta',
            'Teléfono' => $cita->paciente?->telefono,
            'Motivo' => $cita->motivo ?: 'No lo ha indicado',
        ] as $etiqueta => $valor)
            <tr>
                <td style="padding: 10px 14px; border-bottom: 1px solid #f0f4f8; color: #5b6b7c; width: 34%;">{{ $etiqueta }}</td>
                <td style="padding: 10px 14px; border-bottom: 1px solid #f0f4f8;"><strong>{{ $valor }}</strong></td>
            </tr>
        @endforeach
    </table>

    <p style="margin: 0 0 18px;">
        <a href="{{ route('panel.citas.editar', $cita) }}"
           style="display: inline-block; padding: 12px 22px; border-radius: 8px; background: #3a5a80;
                  color: #ffffff; text-decoration: none; font-weight: bold;">
            Ver la cita en tu panel
        </a>
    </p>

    <p style="margin: 0; color: #5b6b7c; font-size: 14px;">
        La cita queda como <strong>pendiente</strong> hasta que tú la confirmes.
    </p>
@endsection
