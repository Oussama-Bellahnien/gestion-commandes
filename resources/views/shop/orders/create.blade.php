@extends('layouts.shop')

@section('title', 'Finaliser ma commande')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('shop.home') }}">Accueil</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('shop.cart.index') }}">Panier</a>
                <i class="bi bi-chevron-right"></i>
                <span>Commande</span>
            </div>
            <h1>Finaliser ma commande</h1>
            <p>Renseignez vos informations de livraison pour valider votre commande.</p>
        </div>

        <a href="{{ route('shop.cart.index') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left"></i> Retour au panier
        </a>
    </div>

    @if (! empty($problems))
        <div class="validation-box mb-3">
            <div class="fw-bold mb-1">
                <i class="bi bi-exclamation-triangle-fill"></i> Votre panier doit etre corrige avant de commander :
            </div>
            <ul class="mb-2">
                @foreach ($problems as $problem)
                    <li>{{ $problem }}</li>
                @endforeach
            </ul>
            <a href="{{ route('shop.cart.index') }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-cart3"></i> Modifier mon panier
            </a>
        </div>
    @endif

    <form action="{{ route('shop.orders.store') }}" method="POST" data-guard>
        @csrf

        <div class="row g-4">

            {{-- ================= Informations de livraison ================= --}}
            <div class="col-lg-7">
                <div class="ui-card">
                    <div class="ui-card__header">
                        <h2 class="ui-card__title"><i class="bi bi-truck"></i> Informations de livraison</h2>
                    </div>

                    <div class="ui-card__body">

                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Nom du client <span class="req">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" id="customer_name" name="customer_name"
                                       class="form-control @error('customer_name') is-invalid @enderror"
                                       value="{{ old('customer_name', auth()->user()->name) }}" required
                                       placeholder="Prenom et nom du destinataire">
                            </div>
                            @error('customer_name')
                                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Adresse de livraison <span class="req">*</span></label>
                            <textarea id="address" name="address" rows="3"
                                      class="form-control @error('address') is-invalid @enderror" required
                                      placeholder="Numero, rue, quartier, ville, code postal">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                            <div class="form-text">Indiquez une adresse complete pour faciliter la livraison.</div>
                        </div>

                        <div class="mb-0">
                            <label for="phone" class="form-label">Telephone (facultatif)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="tel" id="phone" name="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" placeholder="06 00 00 00 00">
                            </div>
                            @error('phone')
                                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Rappel des articles --}}
                <div class="ui-card mt-3">
                    <div class="ui-card__header">
                        <h2 class="ui-card__title"><i class="bi bi-box-seam"></i> Produits commandes</h2>
                        <a href="{{ route('shop.cart.index') }}" class="btn btn-ghost btn-sm">
                            <i class="bi bi-pencil"></i> Modifier
                        </a>
                    </div>

                    <div class="ui-table-wrap">
                        <table class="ui-table">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th class="text-center">Qte</th>
                                    <th class="text-end">Prix unitaire</th>
                                    <th class="text-end">Sous-total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lines as $line)
                                    @php($product = $line['product'])
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $product->image_url }}" alt="" class="thumb">
                                                <div>
                                                    <div class="cell-strong">{{ Str::limit($product->name, 34) }}</div>
                                                    <div class="cell-muted">{{ $product->category?->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center cell-strong">{{ $line['quantity'] }}</td>
                                        <td class="text-end cell-num">@money($line['unit_price'])</td>
                                        <td class="text-end cell-strong cell-num">@money($line['subtotal'])</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ================= Validation ================= --}}
            <div class="col-lg-5">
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
                            <span style="color:var(--ink-500)">Lignes de commande</span>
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
                            <span>Montant total</span>
                            <span class="cell-num">@money($total)</span>
                        </div>

                        <button type="submit" class="btn btn-accent w-100 py-2 mt-3"
                                @disabled(! empty($problems))
                                data-busy-label="Enregistrement de la commande...">
                            <i class="bi bi-check2-circle"></i> Valider ma commande
                        </button>

                        <p class="form-text text-center mt-2 mb-0">
                            Le montant total est recalcule cote serveur a partir des prix en base.
                        </p>
                    </div>
                </div>

                <div class="ui-card mt-3">
                    <div class="ui-card__body" style="font-size:.84rem;color:var(--ink-600)">
                        <div class="d-flex gap-2 mb-2">
                            <i class="bi bi-shield-check" style="color:var(--accent);font-size:1.05rem"></i>
                            <span>Le stock est verifie et reserve dans une transaction SQL.</span>
                        </div>
                        <div class="d-flex gap-2 mb-2">
                            <i class="bi bi-lock" style="color:var(--accent);font-size:1.05rem"></i>
                            <span>Le prix unitaire est fige au moment de la commande.</span>
                        </div>
                        <div class="d-flex gap-2">
                            <i class="bi bi-hourglass-split" style="color:var(--accent);font-size:1.05rem"></i>
                            <span>Votre commande sera creee au statut « En attente ».</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
