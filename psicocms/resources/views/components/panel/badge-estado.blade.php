@props(['estado'])

@php $datos = \App\Models\Cita::ESTADOS[$estado] ?? ['texto' => $estado, 'badge' => 'neutro', 'icono' => null]; @endphp

<x-panel.badge :tipo="$datos['badge']" :icono="$datos['icono']" {{ $attributes }}>{{ $datos['texto'] }}</x-panel.badge>
