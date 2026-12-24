@extends('layouts.admin')

@section('title', 'Ajouter un produit')
@section('heading', 'Nouveau produit')
@section('subheading', 'Ajouter un article au catalogue')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('admin.products.index') }}">Produits</a>
                <i class="bi bi-chevron-right"></i>
                <span>Ajouter</span>
            </div>
            <h1>Ajouter un produit</h1>
            <p>Renseignez les informations, le prix, le stock et l'image du produit.</p>
        </div>
    </div>

    @include('admin.products._form', [
        'action'      => route('admin.products.store'),
        'method'      => 'POST',
        'submitLabel' => 'Enregistrer le produit',
    ])
@endsection
