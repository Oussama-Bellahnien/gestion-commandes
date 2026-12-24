@extends('layouts.admin')

@section('title', $category->name)
@section('heading', $category->name)
@section('subheading', 'Produits appartenant a cette categorie')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('admin.categories.index') }}">Categories</a>
                <i class="bi bi-chevron-right"></i>
                <span>{{ $category->name }}</span>
            </div>
            <h1>{{ $category->name }}</h1>
            <p>{{ $category->description ?: 'Aucune description.' }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-ghost">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-lg"></i> Ajouter un produit
            </a>
        </div>
    </div>

    {{-- Synthese de la categorie --}}
    @php
        $all = $category->products;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <x-stat label="Produits" :value="$all->count()" icon="bi-box-seam" color="indigo" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat label="En stock" :value="$all->where('quantity', '>', 0)->count()"
                    icon="bi-check2-circle" color="emerald" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat label="En rupture" :value="$all->where('quantity', '<=', 0)->count()"
                    icon="bi-x-circle" color="rose" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat label="Valeur du stock"
                    :value="number_format($all->sum(fn ($p) => $p->price * $p->quantity), 2, ',', ' ') . ' DH'"
                    icon="bi-cash-stack" color="sky" small="true" />
        </div>
    </div>

    <div class="ui-card">
        <div class="ui-card__header">
            <h2 class="ui-card__title"><i class="bi bi-box-seam"></i> Produits de la categorie</h2>
            <span class="chip chip--muted">{{ $products->total() }} produit(s)</span>
        </div>

        @if ($products->isEmpty())
            <x-empty-state icon="bi-box" title="Aucun produit dans cette categorie"
                           text="Ajoutez un produit et rattachez-le a « {{ $category->name }} ».">
                <a href="{{ route('admin.products.create') }}" class="btn btn-accent btn-sm">
                    <i class="bi bi-plus-lg"></i> Ajouter un produit
                </a>
            </x-empty-state>
        @else
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-end">Prix</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center">Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $product->image_url }}" alt="" class="thumb">
                                        <div>
                                            <div class="cell-strong">{{ $product->name }}</div>
                                            <div class="cell-muted">#{{ $product->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end cell-strong cell-num">@money($product->price)</td>
                                <td class="text-center">
                                    <span class="chip chip--{{ $product->stock_class }}">
                                        <span class="dot"></span> {{ $product->quantity }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($product->is_active)
                                        <span class="chip chip--success"><i class="bi bi-check-circle"></i> Actif</span>
                                    @else
                                        <span class="chip chip--muted"><i class="bi bi-pause-circle"></i> Inactif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                           class="btn-icon btn-icon--accent" data-bs-toggle="tooltip" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="btn-icon btn-icon--accent" data-bs-toggle="tooltip" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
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
