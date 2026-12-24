@extends('layouts.shop')

@section('title', 'Commande ' . $order->reference)

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('shop.home') }}">Accueil</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('shop.orders.index') }}">Mes commandes</a>
                <i class="bi bi-chevron-right"></i>
                <span>{{ $order->reference }}</span>
            </div>

            <h1 class="d-flex align-items-center gap-2 flex-wrap">
                Commande {{ $order->reference }}
                <x-status-badge :order="$order" />
            </h1>
            <p>Passee le {{ $order->created_at->translatedFormat('l d F Y') }} a {{ $order->created_at->format('H:i') }}</p>
        </div>

        <div class="d-flex gap-2 no-print">
            <button type="button" class="btn btn-ghost" onclick="window.print()">
                <i class="bi bi-printer"></i> Imprimer
            </button>
            <a href="{{ route('shop.orders.index') }}" class="btn btn-ghost">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    @include('shop.orders._detail', ['order' => $order])
@endsection
