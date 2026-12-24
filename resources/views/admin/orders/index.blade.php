@extends('layouts.admin')

@section('title', 'Commandes')
@section('heading', 'Commandes')
@section('subheading', 'Suivez et traitez les commandes des clients')

@section('content')

    <div class="page-head">
        <div>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                <i class="bi bi-chevron-right"></i>
                <span>Commandes</span>
            </div>
            <h1>Liste des commandes</h1>
            <p>{{ $orders->total() }} commande(s) correspondant aux filtres</p>
        </div>
    </div>

    {{-- ============ Filtres par statut ============ --}}
    <div class="tab-pills mb-3">
        <a href="{{ route('admin.orders.index', array_filter(['search' => $search])) }}"
           class="tab-pill {{ $status === '' ? 'is-active' : '' }}">
            <i class="bi bi-collection"></i> Toutes
            <span class="tab-pill__count">{{ $counts[''] }}</span>
        </a>

        @foreach (\App\Models\Order::STATUSES as $key => $label)
            @php
                $icon = match ($key) {
                    'validated' => 'bi-check-circle',
                    'cancelled' => 'bi-x-circle',
                    default     => 'bi-hourglass-split',
                };
            @endphp
            <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'search' => $search])) }}"
               class="tab-pill {{ $status === $key ? 'is-active' : '' }}">
                <i class="bi {{ $icon }}"></i> {{ $label }}
                <span class="tab-pill__count">{{ $counts[$key] }}</span>
            </a>
        @endforeach
    </div>

    <div class="ui-card">

        <div class="ui-card__header">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="filter-bar w-100">
                @if ($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif

                <div class="position-relative flex-grow-1" style="max-width:360px">
                    <i class="bi bi-search position-absolute"
                       style="left:.72rem;top:50%;transform:translateY(-50%);color:var(--ink-400)"></i>
                    <input type="search" name="search" class="form-control" style="padding-left:2.15rem"
                           placeholder="Reference, nom du client ou adresse..." value="{{ $search }}" data-search-debounce>
                </div>

                @if ($search)
                    <a href="{{ route('admin.orders.index', array_filter(['status' => $status])) }}" class="btn btn-ghost btn-sm">
                        <i class="bi bi-x-lg"></i> Effacer la recherche
                    </a>
                @endif
            </form>
        </div>

        @if ($orders->isEmpty())
            <x-empty-state icon="bi-receipt"
                           title="Aucune commande trouvee"
                           text="Aucune commande ne correspond aux criteres selectionnes.">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">
                    <i class="bi bi-arrow-left"></i> Voir toutes les commandes
                </a>
            </x-empty-state>
        @else
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Client</th>
                            <th>Adresse de livraison</th>
                            <th class="text-center">Articles</th>
                            <th>Date</th>
                            <th class="text-end">Montant</th>
                            <th>Statut</th>
                            <th class="text-end" style="width:70px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="cell-strong">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="text-decoration-none" style="color:var(--accent-strong)">
                                        {{ $order->reference }}
                                    </a>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar--sm">{{ $order->user?->initials ?? '?' }}</span>
                                        <div>
                                            <div class="cell-strong">{{ Str::limit($order->customer_name, 20) }}</div>
                                            <div class="cell-muted">{{ $order->user?->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="cell-muted" style="max-width:220px">
                                    {{ Str::limit($order->address, 46) }}
                                </td>

                                <td class="text-center">
                                    <span class="chip chip--muted">{{ $order->lines_count }} ligne(s)</span>
                                </td>

                                <td class="cell-muted">
                                    {{ $order->created_at->translatedFormat('d M Y') }}
                                    <div style="font-size:.76rem">{{ $order->created_at->format('H:i') }}</div>
                                </td>

                                <td class="text-end cell-strong cell-num">@money($order->total)</td>

                                <td><x-status-badge :order="$order" /></td>

                                <td class="text-end">
                                    <a href="{{ route('admin.orders.show', $order) }}"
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
        @endif
    </div>
@endsection
