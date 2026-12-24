@extends('layouts.admin')

@section('title', 'Ajouter une categorie')
@section('heading', 'Nouvelle categorie')
@section('subheading', 'Ajouter une famille de produits au catalogue')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('admin.categories.index') }}">Categories</a>
                <i class="bi bi-chevron-right"></i>
                <span>Ajouter</span>
            </div>
            <h1>Ajouter une categorie</h1>
            <p>Renseignez le nom de la nouvelle categorie.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 col-xl-6">
            @include('admin.categories._form', [
                'action'      => route('admin.categories.store'),
                'method'      => 'POST',
                'submitLabel' => 'Enregistrer la categorie',
            ])
        </div>

        <div class="col-lg-5 col-xl-6">
            <div class="ui-card">
                <div class="ui-card__body">
                    <h3 class="h6 mb-2"><i class="bi bi-lightbulb" style="color:var(--accent)"></i> Bon a savoir</h3>
                    <ul class="mb-0 ps-3" style="font-size:.87rem;color:var(--ink-600)">
                        <li class="mb-2">Une categorie peut contenir plusieurs produits.</li>
                        <li class="mb-2">Un produit n'appartient qu'a une seule categorie.</li>
                        <li class="mb-0">Une categorie contenant des produits ne peut pas etre supprimee.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
