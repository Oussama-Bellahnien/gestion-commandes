{{--
    Avatar d'un utilisateur.

    Affiche la photo televersee si elle existe, sinon l'image generee aux
    initiales (voir App\Support\AvatarImage). L'attribut alt reste vide :
    le nom de l'utilisateur est toujours ecrit a cote, l'image est donc
    decorative pour un lecteur d'ecran.

    Utilisation :
        <x-avatar :user="$order->user" />
        <x-avatar :user="auth()->user()" size="lg" />
--}}

@props([
    'user' => null,
    'size' => null, // null (36px), "sm" (30px) ou "lg" (48px)
])

@php
    $classes = 'avatar avatar--img' . ($size ? " avatar--{$size}" : '');
@endphp

@if ($user)
    <img src="{{ $user->avatar_url }}"
         alt=""
         title="{{ $user->name }}"
         loading="lazy"
         {{ $attributes->merge(['class' => $classes]) }}>
@else
    {{-- Utilisateur supprime : on garde la place et la forme de l'avatar. --}}
    <span {{ $attributes->merge(['class' => 'avatar' . ($size ? " avatar--{$size}" : '')]) }}>?</span>
@endif
