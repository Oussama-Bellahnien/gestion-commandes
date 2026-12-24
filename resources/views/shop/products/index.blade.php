@extends('layouts.shop')

@section('title', $category ? $category->name : 'Catalogue')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('shop.home') }}">Accueil</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('shop.products.index') }}">Catalogue</a>
                @if ($category)
                    <i class="bi bi-chevron-right"></i>
                    <span>{{ $category->name }}</span>
                @endif
            </div>

            <h1>{{ $category ? $category->name : 'Tous les produits' }}</h1>
            <p>
                {{ $products->total() }} produit(s) disponible(s)
                @if ($search) pour « {{ $search }} » @endif
                @if ($category && $category->description) &middot; {{ $category->description }} @endif
            </p>
        </div>
    </div>

    <div class="row g-4">

        {{-- ================= Filtres lateraux ================= --}}
        <aside class="col-lg-3">
            <div class="ui-card" style="position:sticky;top:calc(var(--nav-h) + 1rem)">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-funnel"></i> Filtres</h2>

                    @if ($search || $categoryId || $sort !== 'recent' || $inStock)
                        <a href="{{ route('shop.products.index') }}" class="btn btn-ghost btn-sm">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>

                <div class="ui-card__body">
                    <form action="{{ route('shop.products.index') }}" method="GET">

                        {{-- Recherche --}}
                        <div class="mb-3">
                            <label for="searchInput" class="form-label">Rechercher</label>
                            <input type="search" id="searchInput" name="search" class="form-control"
                                   placeholder="Nom du produit..." value="{{ $search }}">
                        </div>

                        {{-- Tri --}}
                        <div class="mb-3">
                            <label for="sortSelect" class="form-label">Trier par</label>
                            <select id="sortSelect" name="sort" class="form-select" data-auto-submit>
                                <option value="recent"     @selected($sort === 'recent')>Plus recents</option>
                                <option value="price_asc"  @selected($sort === 'price_asc')>Prix croissant</option>
                                <option value="price_desc" @selected($sort === 'price_desc')>Prix decroissant</option>
                                <option value="name"       @selected($sort === 'name')>Nom (A-Z)</option>
                            </select>
                        </div>

                        {{-- Disponibilite --}}
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="inStock" name="in_stock" value="1"
                                   @checked($inStock) data-auto-submit>
                            <label class="form-check-label" for="inStock" style="font-size:.87rem">
                                Uniquement les produits en stock
                            </label>
                        </div>

                        {{-- Categorie courante conservee --}}
                        @if ($category)
                            <input type="hidden" name="category" value="{{ $category->id }}">
                        @endif

                        <button type="submit" class="btn btn-accent w-100 btn-sm">
                            <i class="bi bi-search"></i> Appliquer
                        </button>
                    </form>

                    <hr style="border-color:var(--ink-200)">

                    {{-- Liste des categories --}}
                    <p class="form-label">Categories</p>

                    <div class="d-flex flex-column gap-1">
                        <a href="{{ route('shop.products.index', array_filter(['search' => $search, 'sort' => $sort])) }}"
                           class="shop-link {{ ! $categoryId ? 'is-active' : '' }} justify-content-between">
                            <span><i class="bi bi-collection"></i> Toutes</span>
                        </a>

                        @foreach ($categories as $cat)
                            <a href="{{ route('shop.categories.show', array_merge([$cat], array_filter(['search' => $search, 'sort' => $sort]))) }}"
                               class="shop-link {{ (string) $categoryId === (string) $cat->id ? 'is-active' : '' }} justify-content-between">
                                <span><i class="bi bi-tag"></i> {{ Str::limit($cat->name, 18) }}</span>
                                <span class="chip chip--muted">{{ $cat->products_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>

        {{-- ================= Grille de produits ================= --}}
        <div class="col-lg-9">

            {{-- Filtres actifs --}}
            @if ($search || $categoryId || $inStock)
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <span style="font-size:.82rem;color:var(--ink-500)">Filtres actifs :</span>

                    @if ($search)
                        <span class="chip chip--accent"><i class="bi bi-search"></i> {{ $search }}</span>
                    @endif

                    @if ($category)
                        <span class="chip chip--accent"><i class="bi bi-tag"></i> {{ $category->name }}</span>
                    @endif

                    @if ($inStock)
                        <span class="chip chip--success"><i class="bi bi-check2"></i> En stock</span>
                    @endif

                    <a href="{{ route('shop.products.index') }}" class="btn btn-ghost btn-sm">
                        <i class="bi bi-x-lg"></i> Tout effacer
                    </a>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="ui-card">
                    <x-empty-state icon="bi-search"
                                   title="Aucun produit trouve"
                                   text="Essayez d'elargir votre recherche ou de retirer certains filtres.">
                        <a href="{{ route('shop.products.index') }}" class="btn btn-accent btn-sm">
                            <i class="bi bi-arrow-left"></i> Voir tout le catalogue
                        </a>
                    </x-empty-state>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($products as $product)
                        <div class="col-6 col-md-4">
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>

                @if ($products->hasPages())
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
                        <span style="font-size:.84rem;color:var(--ink-500)">
                            {{ $products->firstItem() }}–{{ $products->lastItem() }} sur {{ $products->total() }} produits
                        </span>
                        {{ $products->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
