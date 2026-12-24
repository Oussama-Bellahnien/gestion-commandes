@extends('layouts.admin')

@section('title', 'Modifier un produit')
@section('heading', 'Modifier le produit')
@section('subheading', $product->name)

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('admin.products.index') }}">Produits</a>
                <i class="bi bi-chevron-right"></i>
                <span>{{ Str::limit($product->name, 28) }}</span>
            </div>
            <h1>Modifier « {{ Str::limit($product->name, 42) }} »</h1>
            <p>Derniere modification le {{ $product->updated_at->translatedFormat('d F Y, H:i') }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('shop.products.show', $product) }}" target="_blank" rel="noopener" class="btn btn-ghost">
                <i class="bi bi-box-arrow-up-right"></i> Voir en boutique
            </a>
            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-ghost">
                <i class="bi bi-eye"></i> Fiche complete
            </a>
        </div>
    </div>

    @include('admin.products._form', [
        'action'      => route('admin.products.update', $product),
        'method'      => 'PUT',
        'submitLabel' => 'Enregistrer les modifications',
    ])
@endsection
