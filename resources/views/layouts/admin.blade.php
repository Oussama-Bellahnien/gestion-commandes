<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Administration') &middot; {{ config('app.name') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/placeholder.svg') }}">

    {{-- Polices --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 + icones --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Feuilles de style de l'application --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="admin-body">

{{-- ===================== Barre laterale ===================== --}}
<aside class="admin-sidebar" id="adminSidebar">

    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <span class="admin-brand__mark"><i class="bi bi-boxes"></i></span>
        <span class="admin-brand__text">
            <span class="admin-brand__name">{{ config('app.name') }}</span>
            <span class="admin-brand__sub">Administration</span>
        </span>
    </a>

    <nav class="admin-nav">
        <div class="admin-nav__label">Pilotage</div>

        <a href="{{ route('admin.dashboard') }}"
           class="admin-nav__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>

        <div class="admin-nav__label">Catalogue</div>

        <a href="{{ route('admin.products.index') }}"
           class="admin-nav__link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
            <i class="bi bi-box-seam"></i> Produits
            <span class="admin-nav__badge">{{ $sidebarCounts['products'] }}</span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="admin-nav__link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
            <i class="bi bi-tags"></i> Categories
            <span class="admin-nav__badge">{{ $sidebarCounts['categories'] }}</span>
        </a>

        <div class="admin-nav__label">Ventes</div>

        <a href="{{ route('admin.orders.index') }}"
           class="admin-nav__link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
            <i class="bi bi-receipt"></i> Commandes
            @if ($sidebarCounts['pending'] > 0)
                <span class="admin-nav__badge admin-nav__badge--warn"
                      data-bs-toggle="tooltip" title="{{ $sidebarCounts['pending'] }} commande(s) en attente">
                    {{ $sidebarCounts['pending'] }}
                </span>
            @else
                <span class="admin-nav__badge">{{ $sidebarCounts['orders'] }}</span>
            @endif
        </a>

        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
           class="admin-nav__link {{ request()->routeIs('admin.orders.index') && request('status') === 'pending' ? 'is-active' : '' }}">
            <i class="bi bi-hourglass-split"></i> En attente
        </a>
    </nav>

    <div class="admin-side-foot">
        <a href="{{ route('shop.home') }}" class="admin-side-foot__link" target="_blank" rel="noopener">
            <i class="bi bi-shop"></i> Voir la boutique
            <i class="bi bi-box-arrow-up-right ms-auto" style="font-size:.78rem"></i>
        </a>

        <a href="https://github.com/Oussama-Bellahnien" class="admin-side-foot__link mt-2" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-github"></i> Code source
            <i class="bi bi-box-arrow-up-right ms-auto" style="font-size:.78rem"></i>
        </a>
    </div>
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

{{-- ===================== Zone principale ===================== --}}
<div class="admin-main">

    <header class="admin-topbar">
        <button class="admin-burger" type="button" aria-label="Ouvrir le menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="me-auto">
            <h1 class="admin-topbar__title">@yield('heading', 'Tableau de bord')</h1>
            <div class="admin-topbar__sub d-none d-sm-block">@yield('subheading', 'Vue d\'ensemble de votre activite')</div>
        </div>

        {{-- Recherche globale sur les produits --}}
        <form action="{{ route('admin.products.index') }}" method="GET" class="admin-search d-none d-md-block">
            <i class="bi bi-search"></i>
            <input type="search" name="search" class="form-control" placeholder="Rechercher un produit..."
                   value="{{ request()->routeIs('admin.products.index') ? request('search') : '' }}">
        </form>

        {{-- Menu utilisateur --}}
        <div class="dropdown">
            <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <x-avatar :user="auth()->user()" />
                <span class="user-chip__text text-start">
                    <span class="user-chip__name d-block">{{ auth()->user()->name }}</span>
                    <span class="user-chip__role">Administrateur</span>
                </span>
                <i class="bi bi-chevron-down ms-1" style="font-size:.7rem;color:var(--ink-400)"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li class="px-3 py-2 border-bottom mb-1">
                    <div class="fw-semibold" style="font-size:.85rem">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size:.76rem">{{ auth()->user()->email }}</div>
                </li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-badge"></i> Mon profil</a></li>
                <li><a class="dropdown-item" href="{{ route('shop.home') }}"><i class="bi bi-shop"></i> Aller a la boutique</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i> Commandes</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right"></i> Se deconnecter
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <main class="admin-content">
        <x-validation-errors />
        @yield('content')
    </main>
</div>

{{-- Notifications et modale de confirmation --}}
<x-flash />
<x-confirm-modal />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
