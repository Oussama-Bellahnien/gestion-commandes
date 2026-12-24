@extends('layouts.shop')

@section('title', 'Mes commandes')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('shop.home') }}">Accueil</a>
                <i class="bi bi-chevron-right"></i>
                <span>Mes commandes</span>
            </div>
            <h1>Mes commandes</h1>
            <p>{{ $orders->total() }} commande(s) passee(s)</p>
        </div>

        <a href="{{ route('shop.products.index') }}" class="btn btn-accent">
            <i class="bi bi-grid"></i> Commander a nouveau
        </a>
    </div>

    @if ($orders->isEmpty())
        <div class="ui-card">
            <x-empty-state icon="bi-bag" title="Aucune commande"
                           text="Vous n'avez pas encore passe de commande. Parcourez le catalogue pour commencer.">
                <a href="{{ route('shop.products.index') }}" class="btn btn-accent">
                    <i class="bi bi-grid"></i> Decouvrir le catalogue
                </a>
            </x-empty-state>
        </div>
    @else
        <div class="ui-card">
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Date</th>
                            <th class="text-center">Articles</th>
                            <th>Livraison</th>
                            <th class="text-end">Montant</th>
                            <th>Statut</th>
                            <th class="text-end" style="width:70px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="cell-strong">
                                    <a href="{{ route('shop.orders.show', $order) }}"
                                       class="text-decoration-none" style="color:var(--accent-strong)">
                                        {{ $order->reference }}
                                    </a>
                                </td>

                                <td class="cell-muted">
                                    {{ $order->created_at->translatedFormat('d M Y') }}
                                    <div style="font-size:.76rem">{{ $order->created_at->format('H:i') }}</div>
                                </td>

                                <td class="text-center">
                                    <span class="chip chip--muted">{{ $order->lines_count }} ligne(s)</span>
                                </td>

                                <td class="cell-muted" style="max-width:240px">
                                    {{ Str::limit($order->address, 44) }}
                                </td>

                                <td class="text-end cell-strong cell-num">@money($order->total)</td>

                                <td><x-status-badge :order="$order" /></td>

                                <td class="text-end">
                                    <a href="{{ route('shop.orders.show', $order) }}"
                                       class="btn-icon btn-icon--accent" data-bs-toggle="tooltip" title="Voir le detail">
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
                    <span class="cell-muted">
                        {{ $orders->firstItem() }}–{{ $orders->lastItem() }} sur {{ $orders->total() }}
                    </span>
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    @endif
@endsection
