@extends('layouts.shop')

@section('title', $product->name)
@section('meta', Str::limit(strip_tags($product->description ?? $product->name), 150))

@section('content')

    <div class="crumbs mb-3">
        <a href="{{ route('shop.home') }}">Accueil</a>
        <i class="bi bi-chevron-right"></i>
        <a href="{{ route('shop.products.index') }}">Catalogue</a>
        <i class="bi bi-chevron-right"></i>
        <a href="{{ route('shop.categories.show', $product->category_id) }}">{{ $product->category?->name }}</a>
        <i class="bi bi-chevron-right"></i>
        <span>{{ Str::limit($product->name, 32) }}</span>
    </div>

    <div class="row g-4 mb-5">

        {{-- ================= Visuel ================= --}}
        <div class="col-lg-6">
            <div class="product-gallery fade-up">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            </div>
        </div>

        {{-- ================= Informations ================= --}}
        <div class="col-lg-6">
            <a href="{{ route('shop.categories.show', $product->category_id) }}" class="chip chip--accent mb-2">
                <i class="bi bi-tag"></i> {{ $product->category?->name ?? 'Sans categorie' }}
            </a>

            <h1 class="mb-2" style="font-size:1.8rem">{{ $product->name }}</h1>

            <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
                <span class="product-price">@money($product->price)</span>

                <span class="chip chip--{{ $product->stock_class }}">
                    <i class="bi {{ $product->quantity > 0 ? 'bi-check-circle' : 'bi-x-circle' }}"></i>
                    {{ $product->quantity > 0 ? $product->quantity . ' unite(s) en stock' : 'Rupture de stock' }}
                </span>
            </div>

            <p style="color:var(--ink-600);white-space:pre-line">
                {{ $product->description ?: 'Aucune description detaillee pour ce produit.' }}
            </p>

            {{-- Caracteristiques --}}
            <div class="spec-grid my-4">
                <div class="spec">
                    <div class="spec__label">Reference</div>
                    <div class="spec__value">#{{ $product->id }}</div>
                </div>
                <div class="spec">
                    <div class="spec__label">Categorie</div>
                    <div class="spec__value">{{ $product->category?->name ?? '—' }}</div>
                </div>
                <div class="spec">
                    <div class="spec__label">Disponibilite</div>
                    <div class="spec__value">{{ $product->stock_label }}</div>
                </div>
                <div class="spec">
                    <div class="spec__label">Prix unitaire</div>
                    <div class="spec__value">@money($product->price)</div>
                </div>
            </div>

            {{-- ================= Ajout au panier ================= --}}
            @if ($product->quantity <= 0)
                <div class="validation-box">
                    <i class="bi bi-x-circle"></i>
                    Ce produit est actuellement en rupture de stock. Revenez prochainement.
                </div>
            @elseif (! auth()->check())
                <div class="ui-card">
                    <div class="ui-card__body d-flex align-items-center gap-3 flex-wrap">
                        <i class="bi bi-lock" style="font-size:1.5rem;color:var(--accent)"></i>
                        <div class="flex-grow-1">
                            <p class="mb-0 fw-semibold">Connectez-vous pour commander</p>
                            <p class="mb-0" style="font-size:.85rem;color:var(--ink-500)">
                                La creation d'un compte prend moins d'une minute.
                            </p>
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-accent">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </a>
                    </div>
                </div>
            @else
                <form action="{{ route('shop.cart.add', $product) }}" method="POST" data-guard>
                    @csrf

                    <div class="d-flex flex-wrap align-items-end gap-3">
                        <div>
                            <label for="quantity" class="form-label">Quantite</label>
                            <div class="qty" data-qty>
                                <button type="button" class="qty__btn" data-qty-minus aria-label="Diminuer">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" id="quantity" name="quantity" class="qty__input"
                                       value="1" min="1" max="{{ $product->quantity }}" aria-label="Quantite">
                                <button type="button" class="qty__btn" data-qty-plus aria-label="Augmenter">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-accent flex-grow-1 py-2" data-busy-label="Ajout en cours...">
                            <i class="bi bi-cart-plus"></i> Ajouter au panier
                        </button>

                        <a href="{{ route('shop.cart.index') }}" class="btn btn-ghost py-2">
                            <i class="bi bi-cart3"></i> Voir le panier
                        </a>
                    </div>

                    <p class="form-text mt-2">
                        <i class="bi bi-info-circle"></i>
                        Maximum {{ $product->quantity }} unite(s) — la quantite commandee ne peut pas depasser le stock.
                    </p>
                </form>
            @endif
        </div>
    </div>

    {{-- ================= Produits similaires ================= --}}
    @if ($related->isNotEmpty())
        <section>
            <div class="section-head">
                <div>
                    <h2>Dans la meme categorie</h2>
                    <p>D'autres produits de « {{ $product->category?->name }} ».</p>
                </div>
                <a href="{{ route('shop.categories.show', $product->category_id) }}" class="btn btn-ghost btn-sm">
                    Voir la categorie <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3">
                @foreach ($related as $item)
                    <div class="col-6 col-md-4 col-lg-3">
                        <x-product-card :product="$item" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
