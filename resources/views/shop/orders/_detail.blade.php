{{--
    Bloc de detail d'une commande, partage par la page de confirmation
    et par la page de suivi d'une commande.
    Variable attendue : $order (avec lines.product.category charges).
--}}
<div class="row g-4">

    {{-- Lignes de la commande --}}
    <div class="col-lg-8">
        <div class="ui-card">
            <div class="ui-card__header">
                <h2 class="ui-card__title"><i class="bi bi-box-seam"></i> Produits commandes</h2>
                <span class="chip chip--muted">
                    {{ $order->lines->count() }} ligne(s) &middot; {{ $order->lines->sum('quantity') }} article(s)
                </span>
            </div>

            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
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
                                                    <a href="{{ route('shop.products.show', $line->product) }}"
                                                       class="text-decoration-none" style="color:inherit">
                                                        {{ $line->product->name }}
                                                    </a>
                                                @else
                                                    Produit indisponible
                                                @endif
                                            </div>
                                            <div class="cell-muted">{{ $line->product?->category?->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center cell-strong">{{ $line->quantity }}</td>
                                <td class="text-end cell-num">@money($line->unit_price)</td>
                                <td class="text-end cell-strong cell-num">@money($line->subtotal)</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ui-card__body" style="border-top:1px solid var(--ink-200)">
                <div class="ms-auto" style="max-width:320px">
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

    {{-- Informations de la commande --}}
    <div class="col-lg-4">
        <div class="ui-card">
            <div class="ui-card__header">
                <h2 class="ui-card__title"><i class="bi bi-info-circle"></i> Informations</h2>
                <x-status-badge :order="$order" />
            </div>

            <div class="ui-card__body">
                <div class="detail-row">
                    <span class="detail-row__label">Reference</span>
                    <span class="detail-row__value">{{ $order->reference }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row__label">Date de commande</span>
                    <span class="detail-row__value">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row__label">Statut</span>
                    <span class="detail-row__value">{{ $order->status_label }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row__label">Montant total</span>
                    <span class="detail-row__value">@money($order->total)</span>
                </div>
            </div>
        </div>

        <div class="ui-card mt-3">
            <div class="ui-card__header">
                <h2 class="ui-card__title"><i class="bi bi-truck"></i> Livraison</h2>
            </div>

            <div class="ui-card__body">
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
                    <span class="detail-row__label mb-1">Adresse</span>
                    <span class="detail-row__value text-start" style="white-space:pre-line">{{ $order->address }}</span>
                </div>
            </div>
        </div>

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
                        <p class="timeline__title">{{ $order->status_label }}</p>
                        <span class="timeline__time">
                            @if ($order->status === 'pending')
                                En cours de traitement par notre equipe.
                            @elseif ($order->status === 'validated')
                                Validee le {{ $order->updated_at->translatedFormat('d M Y, H:i') }}.
                            @else
                                Annulee le {{ $order->updated_at->translatedFormat('d M Y, H:i') }}.
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
