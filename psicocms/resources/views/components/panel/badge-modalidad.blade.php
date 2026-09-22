@props(['modalidad'])

@php $datos = \App\Models\Cita::MODALIDADES[$modalidad] ?? ['texto' => $modalidad, 'badge' => 'neutro', 'icono' => null]; @endphp

<x-panel.badge :tipo="$datos['badge']" :icono="$datos['icono']" {{ $attributes }}>{{ $datos['texto'] }}</x-panel.badge>
