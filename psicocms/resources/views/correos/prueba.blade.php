@extends('correos._base')

@section('asunto', 'Prueba de PsicoCMS')
@section('titulo', 'Tu correo está listo')

@section('cuerpo')
    <p style="margin: 0 0 14px;">Hola{{ $nombre ? ', '.$nombre : '' }}:</p>

    <p style="margin: 0 0 14px;">
        Si estás leyendo esto, tu panel ya puede enviarte correos. A partir de ahora recibirás aquí
        el aviso cada vez que alguien reserve una cita desde tu web.
    </p>

    <p style="margin: 0; color: #5b6b7c; font-size: 14px;">
        No hace falta que respondas a este mensaje.
    </p>
@endsection
