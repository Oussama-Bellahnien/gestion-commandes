{{--
    Etat vide reutilisable (aucun resultat, liste vide...).

    <x-empty-state icon="bi-inbox" title="Aucun produit" text="..." >
        <a href="..." class="btn btn-accent btn-sm">Ajouter</a>
    </x-empty-state>
--}}
@props([
    'icon'  => 'bi-inbox',
    'title' => 'Aucun resultat',
    'text'  => null,
])

<div class="empty">
    <div class="empty__icon"><i class="bi {{ $icon }}"></i></div>
    <h5>{{ $title }}</h5>
    @if ($text)
        <p>{{ $text }}</p>
    @endif
    {{ $slot }}
</div>
