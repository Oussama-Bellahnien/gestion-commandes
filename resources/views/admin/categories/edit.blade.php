@extends('layouts.admin')

@section('title', 'Modifier une categorie')
@section('heading', 'Modifier la categorie')
@section('subheading', $category->name)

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
            <h1>Modifier « {{ $category->name }} »</h1>
            <p>Categorie creee le {{ $category->created_at->translatedFormat('d F Y') }}</p>
        </div>

        <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-ghost">
            <i class="bi bi-eye"></i> Voir les produits
        </a>
    </div>

    <div class="row">
        <div class="col-lg-7 col-xl-6">
            @include('admin.categories._form', [
                'action'      => route('admin.categories.update', $category),
                'method'      => 'PUT',
                'submitLabel' => 'Enregistrer les modifications',
            ])
        </div>

        <div class="col-lg-5 col-xl-6">
            <div class="ui-card">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-info-circle"></i> Details</h2>
                </div>
                <div class="ui-card__body">
                    <div class="detail-row">
                        <span class="detail-row__label">Identifiant</span>
                        <span class="detail-row__value">#{{ $category->id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Lien (slug)</span>
                        <span class="detail-row__value">{{ $category->slug }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Produits rattaches</span>
                        <span class="detail-row__value">{{ $category->products()->count() }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Derniere modification</span>
                        <span class="detail-row__value">{{ $category->updated_at->translatedFormat('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            @php($productsCount = $category->products()->count())

            <div class="ui-card mt-3">
                <div class="ui-card__body d-flex align-items-center gap-3">
                    <span class="modal-icon modal-icon--danger"><i class="bi bi-trash"></i></span>
                    <div class="flex-grow-1">
                        <h3 class="h6 mb-1">Supprimer cette categorie</h3>
                        <p class="mb-0" style="font-size:.84rem;color:var(--ink-500)">
                            @if ($productsCount > 0)
                                Impossible : {{ $productsCount }} produit(s) y sont rattaches.
                            @else
                                Cette action est definitive.
                            @endif
                        </p>
                    </div>

                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                                @disabled($productsCount > 0)
                                data-confirm="La categorie « {{ $category->name }} » sera definitivement supprimee."
                                data-confirm-title="Supprimer cette categorie ?">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
