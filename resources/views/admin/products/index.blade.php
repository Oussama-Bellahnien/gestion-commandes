@extends('layouts.admin')

@section('title', 'Produits')
@section('heading', 'Produits')
@section('subheading', 'Gerez le catalogue, les prix et les stocks')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <i class="bi bi-chevron-right"></i>
                <span>Produits</span>
            </div>
            <h1>Liste des produits</h1>
            <p>{{ $products->total() }} produit(s) correspondant aux filtres</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-lg"></i> Ajouter un produit
        </a>
    </div>

    <div class="ui-card">

        {{-- ============ Filtres ============ --}}
        <div class="ui-card__header">
            <form action="{{ route('admin.products.index') }}" method="GET" class="filter-bar w-100">

                <div class="position-relative flex-grow-1" style="max-width:300px">
                    <i class="bi bi-search position-absolute"
                       style="left:.72rem;top:50%;transform:translateY(-50%);color:var(--ink-400)"></i>
                    <input type="search" name="search" class="form-control" style="padding-left:2.15rem"
                           placeholder="Rechercher un produit..." value="{{ $search }}" data-search-debounce>
                </div>

                <select name="category" class="form-select" style="max-width:210px" data-auto-submit>
                    <option value="">Toutes les categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <select name="stock" class="form-select" style="max-width:190px" data-auto-submit>
                    <option value="">Tous les stocks</option>
                    <option value="in"  @selected($stock === 'in')>En stock (&gt; 5)</option>
                    <option value="low" @selected($stock === 'low')>Stock faible (1-5)</option>
                    <option value="out" @selected($stock === 'out')>En rupture</option>
                </select>

                <button type="submit" class="btn btn-ghost btn-sm">
                    <i class="bi bi-funnel"></i> Filtrer
                </button>

                @if ($search || $categoryId || $stock)
                    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">
                        <i class="bi bi-x-lg"></i> Reinitialiser
                    </a>
                @endif
            </form>
        </div>

        @if ($products->isEmpty())
            <x-empty-state icon="bi-box"
                           title="Aucun produit trouve"
                           text="Aucun produit ne correspond aux criteres selectionnes.">
                @if ($search || $categoryId || $stock)
                    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">
                        <i class="bi bi-arrow-left"></i> Voir tous les produits
                    </a>
                @else
                    <a href="{{ route('admin.products.create') }}" class="btn btn-accent btn-sm">
                        <i class="bi bi-plus-lg"></i> Ajouter un produit
                    </a>
                @endif
            </x-empty-state>
        @else
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Categorie</th>
                            <th class="text-end">Prix</th>
                            <th style="width:170px">Stock</th>
                            <th class="text-center">Statut</th>
                            <th class="text-end" style="width:180px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="thumb">
                                        <div style="min-width:0">
                                            <div class="cell-strong">{{ Str::limit($product->name, 38) }}</div>
                                            <div class="cell-muted">#{{ $product->id }} &middot; {{ $product->slug }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <a href="{{ route('admin.categories.show', $product->category_id) }}" class="chip chip--accent">
                                        <i class="bi bi-tag"></i> {{ $product->category?->name ?? '—' }}
                                    </a>
                                </td>

                                <td class="text-end cell-strong cell-num">@money($product->price)</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="cell-strong cell-num">{{ $product->quantity }}</span>
                                        <span class="chip chip--{{ $product->stock_class }}">
                                            <span class="dot"></span> {{ $product->stock_label }}
                                        </span>
                                    </div>
                                    <div class="meter">
                                        <div class="meter__fill meter__fill--{{ $product->stock_class }}"
                                             style="width: {{ min(100, $product->quantity / 20 * 100) }}%"></div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <form action="{{ route('admin.products.toggle', $product) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="chip chip--{{ $product->is_active ? 'success' : 'muted' }} border-0"
                                                style="cursor:pointer"
                                                data-bs-toggle="tooltip"
                                                title="{{ $product->is_active ? 'Desactiver ce produit' : 'Activer ce produit' }}">
                                            <i class="bi {{ $product->is_active ? 'bi-check-circle' : 'bi-pause-circle' }}"></i>
                                            {{ $product->is_active ? 'Actif' : 'Inactif' }}
                                        </button>
                                    </form>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('shop.products.show', $product) }}" target="_blank" rel="noopener"
                                           class="btn-icon" data-bs-toggle="tooltip" title="Voir dans la boutique">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>

                                        <a href="{{ route('admin.products.show', $product) }}"
                                           class="btn-icon btn-icon--accent" data-bs-toggle="tooltip" title="Fiche produit">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="btn-icon btn-icon--accent" data-bs-toggle="tooltip" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon--danger"
                                                    data-bs-toggle="tooltip" title="Supprimer"
                                                    data-confirm="Le produit « {{ $product->name }} » et son image seront definitivement supprimes."
                                                    data-confirm-title="Supprimer ce produit ?">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="ui-card__header" style="border-bottom:0;border-top:1px solid var(--ink-200)">
                    <span class="cell-muted">
                        {{ $products->firstItem() }}–{{ $products->lastItem() }} sur {{ $products->total() }}
                    </span>
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
