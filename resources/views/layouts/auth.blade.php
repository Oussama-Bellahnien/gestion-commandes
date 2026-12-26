<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Connexion') &middot; {{ config('app.name') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/placeholder.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/shop.css') }}" rel="stylesheet">
</head>
<body>

<div class="auth-wrap">

    {{-- Colonne de presentation --}}
    <section class="auth-visual">
        <a href="{{ route('shop.home') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none">
            <span class="shop-brand__mark"><i class="bi bi-bag-check"></i></span>
            <span class="fw-bold fs-5">{{ config('app.name') }}</span>
        </a>

        <div>
            <h2>@yield('visual-title', 'Gerez votre catalogue et vos commandes')</h2>
            <p class="mb-4">@yield('visual-text', 'Une application complete pour administrer les produits, les categories, les stocks et le suivi des commandes clients.')</p>

            <div class="auth-feature">
                <span class="auth-feature__icon"><i class="bi bi-box-seam"></i></span>
                <div>
                    <p class="auth-feature__title">Catalogue et stocks</p>
                    <p class="auth-feature__text">Produits, categories et quantites disponibles en temps reel.</p>
                </div>
            </div>

            <div class="auth-feature">
                <span class="auth-feature__icon"><i class="bi bi-cart-check"></i></span>
                <div>
                    <p class="auth-feature__title">Commandes securisees</p>
                    <p class="auth-feature__text">Verification du stock et transactions SQL a chaque validation.</p>
                </div>
            </div>

            <div class="auth-feature mb-0">
                <span class="auth-feature__icon"><i class="bi bi-graph-up-arrow"></i></span>
                <div>
                    <p class="auth-feature__title">Statistiques</p>
                    <p class="auth-feature__text">Tableau de bord, chiffre d'affaires et suivi des statuts.</p>
                </div>
            </div>
        </div>

        <p class="mb-0" style="font-size:.8rem;color:rgba(226,232,240,.6)">
            Laravel {{ app()->version() }} &middot; PHP {{ PHP_VERSION }} &middot; MySQL
        </p>
    </section>

    {{-- Colonne du formulaire --}}
    <section class="auth-panel">
        <div class="auth-form fade-up">
            @yield('content')
        </div>
    </section>
</div>

<x-flash />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
