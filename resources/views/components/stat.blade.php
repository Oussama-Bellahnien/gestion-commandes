{{--
    Carte statistique du tableau de bord.

    Exemple :
    <x-stat label="Produits" :value="42" icon="bi-box-seam" color="indigo" foot="Catalogue complet" />
--}}
@props([
    'label',
    'value',
    'icon'  => 'bi-bar-chart',
    'color' => 'indigo',
    'foot'  => null,
    'small' => false,
    'href'  => null,
])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif class="stat stat--{{ $color }} d-block text-decoration-none">
    <div class="stat__head">
        <span class="stat__label">{{ $label }}</span>
        <span class="stat__icon"><i class="bi {{ $icon }}"></i></span>
    </div>

    <div class="stat__value {{ $small ? 'stat__value--sm' : '' }}">{{ $value }}</div>

    @if ($foot)
        <div class="stat__foot">{!! $foot !!}</div>
    @endif
</{{ $tag }}>
