@extends('layouts.admin')

@section('title', $product->name)
@section('heading', 'Fiche produit')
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
            <h1>{{ $product->name }}</h1>
            <p>Produit #{{ $product->id }} &middot; ajoute le {{ $product->created_at->translatedFormat('d F Y') }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('shop.products.show', $product) }}" target="_blank" rel="noopener" class="btn btn-ghost">
                <i class="bi bi-box-arrow-up-right"></i> Voir en boutique
            </a>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-accent">
                <i class="bi bi-pencil"></i> Modifier
            </a>
        </div>
    </div>

    <div class="row g-3">

        {{-- Image et description --}}
        <div class="col-lg-5">
            <div class="ui-card">
                <div class="ui-card__body">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         class="w-100 rounded" style="border:1px solid var(--ink-200);object-fit:cover;aspect-ratio:4/3">
                </div>
            </div>

            <div class="ui-card mt-3">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-card-text"></i> Description</h2>
                </div>
                <div class="ui-card__body">
                    <p class="mb-0" style="font-size:.9rem;white-space:pre-line">
                        {{ $product->description ?: 'Aucune description renseignee.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Caracteristiques --}}
        <div class="col-lg-7">
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-3">
                    <x-stat label="Prix" :value="number_format($product->price, 2, ',', ' ') . ' DH'"
                            icon="bi-tag" color="indigo" small="true" />
                </div>
                <div class="col-6 col-md-3">
                    <x-stat label="Stock" :value="$product->quantity" icon="bi-boxes"
                            :color="$product->quantity <= 0 ? 'rose' : ($product->quantity <= 5 ? 'amber' : 'emerald')" />
                </div>
                <div class="col-6 col-md-3">
                    @php($sold = $product->orders->sum(fn ($o) => $o->pivot->quantity))
                    <x-stat label="Vendus" :value="$sold" icon="bi-cart-check" color="sky" />
                </div>
                <div class="col-6 col-md-3">
                    <x-stat label="Valeur stock"
                            :value="number_format($product->price * $product->quantity, 2, ',', ' ') . ' DH'"
                            icon="bi-cash-stack" color="violet" small="true" />
                </div>
            </div>

            <div class="ui-card">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-info-circle"></i> Caracteristiques</h2>

                    @if ($product->is_active)
                        <span class="chip chip--success"><i class="bi bi-check-circle"></i> Actif en boutique</span>
                    @else
                        <span class="chip chip--muted"><i class="bi bi-pause-circle"></i> Inactif</span>
                    @endif
                </div>

                <div class="ui-card__body">
                    <div class="detail-row">
                        <span class="detail-row__label">Identifiant</span>
                        <span class="detail-row__value">#{{ $product->id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Nom</span>
                        <span class="detail-row__value">{{ $product->name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Lien (slug)</span>
                        <span class="detail-row__value">{{ $product->slug }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Categorie</span>
                        <span class="detail-row__value">
                            <a href="{{ route('admin.categories.show', $product->category_id) }}" class="chip chip--accent">
                                <i class="bi bi-tag"></i> {{ $product->category?->name ?? '—' }}
                            </a>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Prix unitaire</span>
                        <span class="detail-row__value">@money($product->price)</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Etat du stock</span>
                        <span class="detail-row__value">
                            <span class="chip chip--{{ $product->stock_class }}">
                                <span class="dot"></span> {{ $product->quantity }} — {{ $product->stock_label }}
                            </span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Fichier image</span>
                        <span class="detail-row__value">{{ $product->image ?: 'Aucune image' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Derniere modification</span>
                        <span class="detail-row__value">{{ $product->updated_at->translatedFormat('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            {{-- Historique des commandes contenant ce produit --}}
            <div class="ui-card mt-3">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-clock-history"></i> Commandes contenant ce produit</h2>
                    <span class="chip chip--muted">{{ $orders->total() }}</span>
                </div>

                @if ($orders->isEmpty())
                    <x-empty-state icon="bi-receipt" title="Jamais commande"
                                   text="Ce produit n'apparait dans aucune commande pour le moment." />
                @else
                    <div class="ui-table-wrap">
                        <table class="ui-table">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>Client</th>
                                    <th class="text-center">Qte</th>
                                    <th class="text-end">Prix unitaire</th>
                                    <th>Statut</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td class="cell-strong">{{ $order->reference }}</td>
                                        <td>{{ Str::limit($order->customer_name, 20) }}</td>
                                        <td class="text-center cell-strong">{{ $order->pivot->quantity }}</td>
                                        <td class="text-end cell-num">@money($order->pivot->unit_price)</td>
                                        <td><x-status-badge :order="$order" /></td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-icon btn-icon--accent">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($orders->hasPages())
                        <div class="ui-card__header" style="border-bottom:0;border-top:1px solid var(--ink-200)">
                            <span class="cell-muted">{{ $orders->total() }} commande(s)</span>
                            {{ $orders->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
