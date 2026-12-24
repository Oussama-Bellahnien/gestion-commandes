@extends('layouts.shop')

@section('title', 'Accueil')

@section('content')

    {{-- ================= Banniere ================= --}}
    <section class="hero mb-5 fade-up">
        <span class="hero__eyebrow">
            <i class="bi bi-stars"></i> Catalogue en ligne
        </span>

        <h1>Trouvez le bon produit,<br>commandez en quelques clics.</h1>

        <p>
            Informatique, telephonie, audio, electromenager, accessoires et gaming :
            parcourez le catalogue, verifiez les stocks disponibles et passez commande en toute simplicite.
        </p>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('shop.products.index') }}" class="btn btn-hero">
                <i class="bi bi-grid"></i> Parcourir le catalogue
            </a>

            @guest
                <a href="{{ route('register') }}" class="btn btn-hero-ghost">
                    <i class="bi bi-person-plus"></i> Creer un compte
                </a>
            @else
                <a href="{{ route('shop.cart.index') }}" class="btn btn-hero-ghost">
                    <i class="bi bi-cart3"></i> Mon panier ({{ $cartCount }})
                </a>
            @endguest
        </div>

        <div class="hero__stats">
            <div>
                <div class="hero__stat-value">{{ $stats['products'] }}</div>
                <div class="hero__stat-label">Produits disponibles</div>
            </div>
            <div>
                <div class="hero__stat-value">{{ $stats['categories'] }}</div>
                <div class="hero__stat-label">Categories</div>
            </div>
            <div>
                <div class="hero__stat-value">24/7</div>
                <div class="hero__stat-label">Commande en ligne</div>
            </div>
        </div>
    </section>

    {{-- ================= Categories ================= --}}
    @if ($categories->isNotEmpty())
        <section class="mb-5">
            <div class="section-head">
                <div>
                    <h2>Parcourir par categorie</h2>
                    <p>Filtrez le catalogue par famille de produits.</p>
                </div>
                <a href="{{ route('shop.products.index') }}" class="btn btn-ghost btn-sm">
                    Tout voir <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3">
                @foreach ($categories as $category)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('shop.categories.show', $category) }}" class="cat-card">
                            <span class="cat-card__icon"><i class="bi bi-tag"></i></span>
                            <div style="min-width:0">
                                <p class="cat-card__name">{{ Str::limit($category->name, 18) }}</p>
                                <span class="cat-card__count">{{ $category->products_count }} produit(s)</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================= Produits en vedette ================= --}}
    @if ($featured->isNotEmpty())
        <section class="mb-5">
            <div class="section-head">
                <div>
                    <h2>Les mieux approvisionnes</h2>
                    <p>Disponibles immediatement, en quantite.</p>
                </div>
            </div>

            <div class="row g-3">
                @foreach ($featured as $product)
                    <div class="col-6 col-lg-3">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================= Nouveautes ================= --}}
    <section class="mb-4">
        <div class="section-head">
            <div>
                <h2>Derniers produits ajoutes</h2>
                <p>Les nouveautes du catalogue.</p>
            </div>
            <a href="{{ route('shop.products.index', ['sort' => 'recent']) }}" class="btn btn-ghost btn-sm">
                Voir tout <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if ($latest->isEmpty())
            <div class="ui-card">
                <x-empty-state icon="bi-box" title="Le catalogue est vide"
                               text="Aucun produit n'est disponible pour le moment. Revenez bientot." />
            </div>
        @else
            <div class="row g-3">
                @foreach ($latest as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ================= Arguments ================= --}}
    <section class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="ui-card ui-card--hover h-100">
                <div class="ui-card__body d-flex gap-3">
                    <span class="cat-card__icon"><i class="bi bi-box-seam"></i></span>
                    <div>
                        <h3 class="h6 mb-1">Stocks en temps reel</h3>
                        <p class="mb-0" style="font-size:.85rem;color:var(--ink-500)">
                            La quantite affichee est celle reellement disponible en base.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ui-card ui-card--hover h-100">
                <div class="ui-card__body d-flex gap-3">
                    <span class="cat-card__icon"><i class="bi bi-shield-check"></i></span>
                    <div>
                        <h3 class="h6 mb-1">Commande securisee</h3>
                        <p class="mb-0" style="font-size:.85rem;color:var(--ink-500)">
                            Verification du stock et transaction SQL a chaque validation.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ui-card ui-card--hover h-100">
                <div class="ui-card__body d-flex gap-3">
                    <span class="cat-card__icon"><i class="bi bi-clock-history"></i></span>
                    <div>
                        <h3 class="h6 mb-1">Suivi des commandes</h3>
                        <p class="mb-0" style="font-size:.85rem;color:var(--ink-500)">
                            Consultez a tout moment le statut de vos commandes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
