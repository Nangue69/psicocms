@props(['tipo' => 'neutro', 'icono' => null])

<span {{ $attributes->merge(['class' => 'badge badge--'.$tipo]) }}>
    @if ($icono)<i class="{{ $icono }}" aria-hidden="true"></i>@endif
    {{ $slot }}
</span>
