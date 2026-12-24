@extends('layouts.shop')

@section('title', 'Commande confirmee')

@section('content')

    <div class="ui-card mb-4 fade-up">
        <div class="confirm-hero">
            <div class="confirm-hero__icon"><i class="bi bi-check-lg"></i></div>

            <h1 class="mb-2">Merci, votre commande est enregistree !</h1>
            <p class="mb-3" style="color:var(--ink-500);max-width:52ch;margin-inline:auto">
                Un recapitulatif complet est disponible ci-dessous. Vous pouvez suivre
                l'evolution du statut depuis la page « Mes commandes ».
            </p>

            <span class="ref-badge">
                <i class="bi bi-receipt"></i> {{ $order->reference }}
            </span>

            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4 no-print">
                <a href="{{ route('shop.products.index') }}" class="btn btn-accent">
                    <i class="bi bi-grid"></i> Continuer mes achats
                </a>
                <a href="{{ route('shop.orders.index') }}" class="btn btn-ghost">
                    <i class="bi bi-bag"></i> Mes commandes
                </a>
                <button type="button" class="btn btn-ghost" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    @include('shop.orders._detail', ['order' => $order])
@endsection
