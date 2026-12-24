@extends('layouts.shop')

@section('title', 'Mon panier')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('shop.home') }}">Accueil</a>
                <i class="bi bi-chevron-right"></i>
                <span>Panier</span>
            </div>
            <h1>Mon panier</h1>
            <p>{{ $count }} article(s) dans votre panier</p>
        </div>

        <a href="{{ route('shop.products.index') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left"></i> Continuer mes achats
        </a>
    </div>

    @if ($lines->isEmpty())
        <div class="ui-card">
            <x-empty-state icon="bi-cart-x" title="Votre panier est vide"
                           text="Parcourez le catalogue et ajoutez les produits que vous souhaitez commander.">
                <a href="{{ route('shop.products.index') }}" class="btn btn-accent">
                    <i class="bi bi-grid"></i> Decouvrir le catalogue
                </a>
            </x-empty-state>
        </div>
    @else

        {{-- Avertissements de stock --}}
        @if (! empty($problems))
            <div class="validation-box mb-3">
                <div class="fw-bold mb-1">
                    <i class="bi bi-exclamation-triangle-fill"></i> Certains articles posent probleme :
                </div>
                <ul class="mb-0">
                    @foreach ($problems as $problem)
                        <li>{{ $problem }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">

            {{-- ================= Lignes du panier ================= --}}
            <div class="col-lg-8">
                <div class="ui-card">
                    <div class="ui-card__header">
                        <h2 class="ui-card__title"><i class="bi bi-cart3"></i> Articles selectionnes</h2>

                        <form action="{{ route('shop.cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm"
                                    data-confirm="Tous les articles seront retires de votre panier."
                                    data-confirm-title="Vider le panier ?"
                                    data-confirm-action="Vider">
                                <i class="bi bi-trash"></i> Vider le panier
                            </button>
                        </form>
                    </div>

                    @foreach ($lines as $line)
                        @php($product = $line['product'])

                        <div class="cart-line" data-cart-line>

                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="cart-line__img">

                            <div class="cart-line__info">
                                <p class="cart-line__name">
                                    <a href="{{ route('shop.products.show', $product) }}">{{ $product->name }}</a>
                                </p>
                                <div class="cart-line__meta">
                                    {{ $product->category?->name }} &middot; @money($line['unit_price']) l'unite
                                </div>

                                @if (! $line['purchasable'])
                                    <span class="chip chip--danger mt-1">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        @if (! $product->is_active)
                                            Produit retire de la vente
                                        @else
                                            Stock insuffisant ({{ $line['stock_left'] }} disponible(s))
                                        @endif
                                    </span>
                                @elseif ($line['stock_left'] <= 5)
                                    <span class="chip chip--warning mt-1">
                                        <i class="bi bi-exclamation-triangle"></i> Plus que {{ $line['stock_left'] }} en stock
                                    </span>
                                @endif
                            </div>

                            {{-- Modification de la quantite --}}
                            <form action="{{ route('shop.cart.update', $product) }}" method="POST"
                                  class="d-flex align-items-center gap-2">
                                @csrf
                                @method('PATCH')

                                <div class="qty" data-qty>
                                    <button type="button" class="qty__btn" data-qty-minus aria-label="Diminuer">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number" name="quantity" class="qty__input"
                                           value="{{ $line['quantity'] }}" min="1"
                                           max="{{ max(1, $line['stock_left']) }}"
                                           aria-label="Quantite pour {{ $product->name }}">
                                    <button type="button" class="qty__btn" data-qty-plus aria-label="Augmenter">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>

                                <button type="submit" class="btn btn-accent btn-sm d-none" data-cart-update
                                        data-bs-toggle="tooltip" title="Enregistrer la nouvelle quantite">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>

                            <div class="cart-line__sub" style="min-width:110px;text-align:right">
                                @money($line['subtotal'])
                            </div>

                            {{-- Suppression --}}
                            <form action="{{ route('shop.cart.remove', $product) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon btn-icon--danger"
                                        data-bs-toggle="tooltip" title="Retirer du panier">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ================= Recapitulatif ================= --}}
            <div class="col-lg-4">
                <div class="ui-card summary">
                    <div class="ui-card__header">
                        <h2 class="ui-card__title"><i class="bi bi-receipt"></i> Recapitulatif</h2>
                    </div>

                    <div class="ui-card__body">
                        <div class="totals-row">
                            <span style="color:var(--ink-500)">Articles</span>
                            <span class="cell-num">{{ $count }}</span>
                        </div>
                        <div class="totals-row">
                            <span style="color:var(--ink-500)">Lignes</span>
                            <span class="cell-num">{{ $lines->count() }}</span>
                        </div>
                        <div class="totals-row">
                            <span style="color:var(--ink-500)">Sous-total</span>
                            <span class="cell-num">@money($total)</span>
                        </div>
                        <div class="totals-row">
                            <span style="color:var(--ink-500)">Livraison</span>
                            <span class="cell-num">Offerte</span>
                        </div>

                        <div class="totals-row totals-row--grand">
                            <span>Total</span>
                            <span class="cell-num">@money($total)</span>
                        </div>

                        <div class="mt-3">
                            @if (empty($problems))
                                <a href="{{ route('shop.orders.create') }}" class="btn btn-accent w-100 py-2">
                                    <i class="bi bi-bag-check"></i> Passer la commande
                                </a>
                            @else
                                <button class="btn btn-accent w-100 py-2" disabled>
                                    <i class="bi bi-slash-circle"></i> Corrigez votre panier
                                </button>
                                <p class="form-text text-center mt-2 mb-0">
                                    Ajustez les quantites signalees ci-contre pour continuer.
                                </p>
                            @endif
                        </div>

                        <a href="{{ route('shop.products.index') }}" class="btn btn-ghost w-100 mt-2">
                            <i class="bi bi-arrow-left"></i> Continuer mes achats
                        </a>
                    </div>
                </div>

                <div class="ui-card mt-3">
                    <div class="ui-card__body d-flex gap-2" style="font-size:.84rem;color:var(--ink-600)">
                        <i class="bi bi-shield-check" style="color:var(--accent);font-size:1.1rem"></i>
                        <span>
                            Le stock est verifie une derniere fois au moment de la validation.
                            Votre commande n'est enregistree que si tous les articles sont disponibles.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
