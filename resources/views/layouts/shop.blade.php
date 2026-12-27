<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta', 'Boutique en ligne : informatique, telephonie, audio, electromenager et accessoires.')">

    <title>@yield('title', 'Boutique') &middot; {{ config('app.name') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/placeholder.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/shop.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="shop-body">

{{-- ===================== Barre de navigation ===================== --}}
<header class="shop-nav">
    <div class="container-xl d-flex align-items-center gap-3">

        <a href="{{ route('shop.home') }}" class="shop-brand">
            <span class="shop-brand__mark"><i class="bi bi-bag-check"></i></span>
            <span class="d-none d-sm-block">
                <span class="shop-brand__name d-block">{{ config('app.name') }}</span>
                <span class="shop-brand__sub">Boutique en ligne</span>
            </span>
        </a>

        {{-- Liens principaux --}}
        <nav class="d-none d-lg-flex align-items-center gap-1 ms-2">
            <a href="{{ route('shop.home') }}"
               class="shop-link {{ request()->routeIs('shop.home') ? 'is-active' : '' }}">
                <i class="bi bi-house"></i> Accueil
            </a>
            <a href="{{ route('shop.products.index') }}"
               class="shop-link {{ request()->routeIs('shop.products.*') || request()->routeIs('shop.categories.*') ? 'is-active' : '' }}">
                <i class="bi bi-grid"></i> Catalogue
            </a>
            @auth
                <a href="{{ route('shop.orders.index') }}"
                   class="shop-link {{ request()->routeIs('shop.orders.index') ? 'is-active' : '' }}">
                    <i class="bi bi-bag"></i> Mes commandes
                </a>
            @endauth
        </nav>

        {{-- Recherche --}}
        <form action="{{ route('shop.products.index') }}" method="GET" class="shop-search ms-auto">
            <i class="bi bi-search"></i>
            <input type="search" name="search" class="form-control"
                   placeholder="Rechercher un produit..." value="{{ request('search') }}"
                   aria-label="Rechercher un produit">
        </form>

        <div class="d-flex align-items-center gap-2 ms-auto ms-lg-0">

            {{-- Panier --}}
            <a href="{{ route('shop.cart.index') }}" class="cart-btn" aria-label="Voir le panier"
               data-bs-toggle="tooltip" title="Mon panier">
                <i class="bi bi-cart3"></i>
                @if ($cartCount > 0)
                    <span class="cart-btn__count">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                @endif
            </a>

            @auth
                <div class="dropdown">
                    <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <x-avatar :user="auth()->user()" />
                        <span class="user-chip__text text-start d-none d-md-block">
                            <span class="user-chip__name d-block">{{ auth()->user()->name }}</span>
                            <span class="user-chip__role">{{ auth()->user()->isAdmin() ? 'Administrateur' : 'Client' }}</span>
                        </span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-semibold" style="font-size:.85rem">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size:.76rem">{{ auth()->user()->email }}</div>
                        </li>

                        @if (auth()->user()->isAdmin())
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Administration
                                </a>
                            </li>
                        @endif

                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-badge"></i> Mon profil</a></li>
                        <li><a class="dropdown-item" href="{{ route('shop.orders.index') }}"><i class="bi bi-bag"></i> Mes commandes</a></li>
                        <li><a class="dropdown-item" href="{{ route('shop.cart.index') }}"><i class="bi bi-cart3"></i> Mon panier</a></li>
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
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm d-none d-sm-inline-flex">
                    <i class="bi bi-box-arrow-in-right"></i> Connexion
                </a>
                <a href="{{ route('register') }}" class="btn btn-accent btn-sm">
                    <i class="bi bi-person-plus"></i> <span class="d-none d-sm-inline">Creer un compte</span>
                </a>
            @endauth

            {{-- Menu mobile --}}
            <button class="btn btn-ghost btn-sm d-lg-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>
</header>

{{-- Menu lateral mobile --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title">Navigation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-1">
        <a href="{{ route('shop.home') }}" class="shop-link"><i class="bi bi-house"></i> Accueil</a>
        <a href="{{ route('shop.products.index') }}" class="shop-link"><i class="bi bi-grid"></i> Catalogue</a>
        <a href="{{ route('shop.cart.index') }}" class="shop-link"><i class="bi bi-cart3"></i> Mon panier ({{ $cartCount }})</a>
        @auth
            <a href="{{ route('shop.orders.index') }}" class="shop-link"><i class="bi bi-bag"></i> Mes commandes</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="shop-link"><i class="bi bi-speedometer2"></i> Administration</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="shop-link"><i class="bi bi-box-arrow-in-right"></i> Connexion</a>
            <a href="{{ route('register') }}" class="shop-link"><i class="bi bi-person-plus"></i> Creer un compte</a>
        @endauth

        <form action="{{ route('shop.products.index') }}" method="GET" class="mt-3">
            <div class="input-group">
                <input type="search" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
                <button class="btn btn-accent" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

{{-- ===================== Contenu ===================== --}}
<main class="flex-grow-1 py-4">
    <div class="container-xl">
        <x-validation-errors />
        @yield('content')
    </div>
</main>

{{-- ===================== Pied de page ===================== --}}
<footer class="shop-footer">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="shop-brand__mark"><i class="bi bi-bag-check"></i></span>
                    <span class="text-white fw-bold fs-5">{{ config('app.name') }}</span>
                </div>
                <p style="font-size:.87rem;max-width:34ch">
                    Application Web de gestion des produits, des categories et des commandes,
                    developpee avec Laravel {{ app()->version() }} et MySQL.
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Boutique</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('shop.home') }}">Accueil</a></li>
                    <li><a href="{{ route('shop.products.index') }}">Tous les produits</a></li>
                    <li><a href="{{ route('shop.cart.index') }}">Mon panier</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Mon compte</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    @auth
                        <li><a href="{{ route('shop.orders.index') }}">Mes commandes</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Connexion</a></li>
                        <li><a href="{{ route('register') }}">Creer un compte</a></li>
                    @endauth
                </ul>
            </div>

            <div class="col-lg-4">
                <h6>Projet pedagogique</h6>
                <p style="font-size:.85rem" class="mb-3">
                    Module « Architecture logicielle et developpement web full stack ».<br>
                    Stack : Laravel, PHP, MySQL, Blade, Bootstrap 5.
                </p>
                <a href="https://github.com/Oussama-Bellahnien" target="_blank" rel="noopener noreferrer"
                   class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded"
                   style="background:rgba(148,163,184,.12);border:1px solid rgba(148,163,184,.22);font-weight:600">
                    <i class="bi bi-github" style="font-size:1.1rem"></i>
                    Code source sur GitHub
                    <i class="bi bi-box-arrow-up-right" style="font-size:.76rem;opacity:.7"></i>
                </a>
            </div>
        </div>

        <div class="shop-footer__bottom d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits reserves.</span>
            <span class="d-flex align-items-center gap-3">
                <a href="https://github.com/Oussama-Bellahnien" target="_blank" rel="noopener noreferrer"
                   class="d-inline-flex align-items-center gap-1">
                    <i class="bi bi-github"></i> Oussama-Bellahnien
                </a>
                <span>Laravel {{ app()->version() }} &middot; PHP {{ PHP_VERSION }}</span>
            </span>
        </div>
    </div>
</footer>

<x-flash />
<x-confirm-modal />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
