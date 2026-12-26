{{--
    Glyphe du logo ShopManager : un sac de courses dont le contenu est valide
    par une coche — le commerce (boutique) et la validation (gestion des commandes).

    Monoline, dessine en currentColor : il prend donc la couleur de son conteneur
    (blanc sur la tuile degradee de la barre de navigation et de la barre laterale).

    Utilisation : <x-logo />  ou  <x-logo size="22" />
--}}
@props(['size' => 20])

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"
     width="{{ $size }}" height="{{ $size }}" fill="none"
     stroke="currentColor" stroke-width="2.3"
     stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true" focusable="false"
     {{ $attributes }}>
    {{-- Anses du sac --}}
    <path d="M11 12.5V9.2a5 5 0 0 1 10 0v3.3"/>
    {{-- Corps du sac --}}
    <path d="M5.6 12.5h20.8l-1.6 14.1a2.5 2.5 0 0 1-2.5 2.2H9.7a2.5 2.5 0 0 1-2.5-2.2Z"/>
    {{-- Coche de validation --}}
    <path d="M12.1 19.8l2.9 2.9 5.6-5.6"/>
</svg>
