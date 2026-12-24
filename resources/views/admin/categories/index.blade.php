@extends('layouts.admin')

@section('title', 'Categories')
@section('heading', 'Categories')
@section('subheading', 'Organisez votre catalogue par famille de produits')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <i class="bi bi-chevron-right"></i>
                <span>Categories</span>
            </div>
            <h1>Liste des categories</h1>
            <p>{{ $categories->total() }} categorie(s) enregistree(s)</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-lg"></i> Ajouter une categorie
        </a>
    </div>

    <div class="ui-card">

        {{-- Barre de recherche --}}
        <div class="ui-card__header">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="filter-bar w-100">
                <div class="position-relative flex-grow-1" style="max-width:340px">
                    <i class="bi bi-search position-absolute"
                       style="left:.72rem;top:50%;transform:translateY(-50%);color:var(--ink-400)"></i>
                    <input type="search" name="search" class="form-control" style="padding-left:2.15rem"
                           placeholder="Rechercher une categorie..." value="{{ $search }}" data-search-debounce>
                </div>

                @if ($search)
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost btn-sm">
                        <i class="bi bi-x-lg"></i> Reinitialiser
                    </a>
                @endif
            </form>
        </div>

        @if ($categories->isEmpty())
            <x-empty-state icon="bi-tags"
                           :title="$search ? 'Aucune categorie trouvee' : 'Aucune categorie'"
                           :text="$search
                                ? 'Aucun resultat pour « ' . $search . ' ». Essayez un autre terme.'
                                : 'Commencez par creer une categorie pour y rattacher vos produits.'">
                @if ($search)
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost btn-sm">
                        <i class="bi bi-arrow-left"></i> Voir toutes les categories
                    </a>
                @else
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-accent btn-sm">
                        <i class="bi bi-plus-lg"></i> Ajouter une categorie
                    </a>
                @endif
            </x-empty-state>
        @else
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>Nom</th>
                            <th>Description</th>
                            <th class="text-center">Produits</th>
                            <th>Creee le</th>
                            <th class="text-end" style="width:150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="cell-muted">{{ $category->id }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                              style="width:34px;height:34px;border-radius:9px;background:var(--accent-soft);color:var(--accent-strong)">
                                            <i class="bi bi-tag"></i>
                                        </span>
                                        <div>
                                            <div class="cell-strong">{{ $category->name }}</div>
                                            <div class="cell-muted">{{ $category->slug }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="cell-muted" style="max-width:280px">
                                    {{ $category->description ? Str::limit($category->description, 70) : '—' }}
                                </td>

                                <td class="text-center">
                                    @if ($category->products_count > 0)
                                        <a href="{{ route('admin.categories.show', $category) }}" class="chip chip--accent">
                                            <i class="bi bi-box-seam"></i> {{ $category->products_count }}
                                        </a>
                                    @else
                                        <span class="chip chip--muted">0</span>
                                    @endif
                                </td>

                                <td class="cell-muted">{{ $category->created_at->translatedFormat('d M Y') }}</td>

                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('admin.categories.show', $category) }}"
                                           class="btn-icon btn-icon--accent" data-bs-toggle="tooltip" title="Voir les produits">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="btn-icon btn-icon--accent" data-bs-toggle="tooltip" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon--danger"
                                                    data-bs-toggle="tooltip"
                                                    title="{{ $category->products_count > 0 ? 'Suppression impossible : categorie non vide' : 'Supprimer' }}"
                                                    @disabled($category->products_count > 0)
                                                    data-confirm="La categorie « {{ $category->name }} » sera definitivement supprimee."
                                                    data-confirm-title="Supprimer cette categorie ?">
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

            @if ($categories->hasPages())
                <div class="ui-card__header" style="border-bottom:0;border-top:1px solid var(--ink-200)">
                    <span class="cell-muted">
                        {{ $categories->firstItem() }}–{{ $categories->lastItem() }} sur {{ $categories->total() }}
                    </span>
                    {{ $categories->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
