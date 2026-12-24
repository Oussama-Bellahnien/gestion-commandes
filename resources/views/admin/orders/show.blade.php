@extends('layouts.admin')

@section('title', 'Commande ' . $order->reference)
@section('heading', 'Commande ' . $order->reference)
@section('subheading', 'Detail et traitement de la commande')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('admin.orders.index') }}">Commandes</a>
                <i class="bi bi-chevron-right"></i>
                <span>{{ $order->reference }}</span>
            </div>
            <h1 class="d-flex align-items-center gap-2 flex-wrap">
                {{ $order->reference }}
                <x-status-badge :order="$order" />
            </h1>
            <p>Passee le {{ $order->created_at->translatedFormat('l d F Y') }} a {{ $order->created_at->format('H:i') }}</p>
        </div>

        <div class="d-flex gap-2 no-print">
            <button type="button" class="btn btn-ghost" onclick="window.print()">
                <i class="bi bi-printer"></i> Imprimer
            </button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row g-3">

        {{-- ============ Lignes de la commande ============ --}}
        <div class="col-lg-8">
            <div class="ui-card">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-box-seam"></i> Produits commandes</h2>
                    <span class="chip chip--muted">{{ $order->lines->count() }} ligne(s) &middot; {{ $order->lines->sum('quantity') }} article(s)</span>
                </div>

                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Categorie</th>
                                <th class="text-center">Quantite</th>
                                <th class="text-end">Prix unitaire</th>
                                <th class="text-end">Sous-total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->lines as $line)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $line->product?->image_url ?? asset('images/placeholder.svg') }}"
                                                 alt="" class="thumb">
                                            <div>
                                                <div class="cell-strong">
                                                    @if ($line->product)
                                                        <a href="{{ route('admin.products.show', $line->product) }}"
                                                           class="text-decoration-none" style="color:inherit">
                                                            {{ $line->product->name }}
                                                        </a>
                                                    @else
                                                        Produit supprime
                                                    @endif
                                                </div>
                                                <div class="cell-muted">#{{ $line->product_id }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="chip chip--accent">
                                            <i class="bi bi-tag"></i> {{ $line->product?->category?->name ?? '—' }}
                                        </span>
                                    </td>

                                    <td class="text-center cell-strong">{{ $line->quantity }}</td>
                                    <td class="text-end cell-num">@money($line->unit_price)</td>
                                    <td class="text-end cell-strong cell-num">@money($line->subtotal)</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Totaux --}}
                <div class="ui-card__body" style="border-top:1px solid var(--ink-200)">
                    <div class="ms-auto" style="max-width:320px">
                        <div class="totals-row">
                            <span style="color:var(--ink-500)">Nombre d'articles</span>
                            <span class="cell-num">{{ $order->lines->sum('quantity') }}</span>
                        </div>
                        <div class="totals-row">
                            <span style="color:var(--ink-500)">Sous-total</span>
                            <span class="cell-num">@money($order->lines->sum('subtotal'))</span>
                        </div>
                        <div class="totals-row">
                            <span style="color:var(--ink-500)">Livraison</span>
                            <span class="cell-num">Offerte</span>
                        </div>
                        <div class="totals-row totals-row--grand">
                            <span>Montant total</span>
                            <span class="cell-num">@money($order->total)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ Client, statut et suivi ============ --}}
        <div class="col-lg-4">

            {{-- Changement de statut --}}
            <div class="ui-card no-print">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-arrow-repeat"></i> Statut de la commande</h2>
                </div>

                <div class="ui-card__body">
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" data-guard>
                        @csrf
                        @method('PATCH')

                        <label for="status" class="form-label">Modifier le statut</label>
                        <select name="status" id="status" class="form-select mb-3">
                            @foreach (\App\Models\Order::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-accent w-100" data-busy-label="Mise a jour...">
                            <i class="bi bi-check-lg"></i> Appliquer le statut
                        </button>
                    </form>

                    <div class="mt-3 p-2 rounded" style="background:var(--ink-50);font-size:.8rem;color:var(--ink-600)">
                        <i class="bi bi-info-circle"></i>
                        Passer la commande en « Annulee » restitue automatiquement le stock des produits.
                        La reactiver le reprend, si le stock le permet.
                    </div>
                </div>
            </div>

            {{-- Informations client --}}
            <div class="ui-card mt-3">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-person"></i> Client et livraison</h2>
                </div>

                <div class="ui-card__body">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="avatar avatar--lg">{{ $order->user?->initials ?? '?' }}</span>
                        <div>
                            <div class="fw-bold">{{ $order->customer_name }}</div>
                            <div style="font-size:.82rem;color:var(--ink-500)">
                                {{ $order->user?->email ?? 'Compte supprime' }}
                            </div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <span class="detail-row__label">Nom du client</span>
                        <span class="detail-row__value">{{ $order->customer_name }}</span>
                    </div>

                    @if ($order->phone)
                        <div class="detail-row">
                            <span class="detail-row__label">Telephone</span>
                            <span class="detail-row__value">{{ $order->phone }}</span>
                        </div>
                    @endif

                    <div class="detail-row flex-column align-items-start">
                        <span class="detail-row__label mb-1">Adresse de livraison</span>
                        <span class="detail-row__value text-start" style="white-space:pre-line">{{ $order->address }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-row__label">Compte utilisateur</span>
                        <span class="detail-row__value">#{{ $order->user_id }}</span>
                    </div>
                </div>
            </div>

            {{-- Recapitulatif --}}
            <div class="ui-card mt-3">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-clock-history"></i> Suivi</h2>
                </div>

                <div class="ui-card__body">
                    <div class="timeline">
                        <div class="timeline__item">
                            <span class="timeline__dot timeline__dot--done"></span>
                            <p class="timeline__title">Commande enregistree</p>
                            <span class="timeline__time">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>

                        <div class="timeline__item">
                            <span class="timeline__dot {{
                                $order->status === 'cancelled' ? 'timeline__dot--cancelled'
                                    : ($order->status === 'validated' ? 'timeline__dot--done' : 'timeline__dot--current')
                            }}"></span>
                            <p class="timeline__title">Statut actuel : {{ $order->status_label }}</p>
                            <span class="timeline__time">
                                Mis a jour le {{ $order->updated_at->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>
                    </div>

                    <hr style="border-color:var(--ink-200)">

                    <div class="detail-row">
                        <span class="detail-row__label">Identifiant</span>
                        <span class="detail-row__value">#{{ $order->id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Reference</span>
                        <span class="detail-row__value">{{ $order->reference }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row__label">Montant total</span>
                        <span class="detail-row__value">@money($order->total)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
