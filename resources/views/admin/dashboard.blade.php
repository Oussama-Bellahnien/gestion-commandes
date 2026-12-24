@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('heading', 'Tableau de bord')
@section('subheading', 'Vue d\'ensemble du catalogue et des ventes')

@section('content')

    {{-- ================= Cartes statistiques ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <x-stat label="Produits" :value="$stats['products']" icon="bi-box-seam" color="indigo"
                    :href="route('admin.products.index')"
                    :foot="'<i class=\'bi bi-arrow-right-short\'></i> Gerer le catalogue'" />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat label="Categories" :value="$stats['categories']" icon="bi-tags" color="violet"
                    :href="route('admin.categories.index')"
                    :foot="'<i class=\'bi bi-arrow-right-short\'></i> Gerer les categories'" />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat label="Commandes" :value="$stats['orders']" icon="bi-receipt" color="sky"
                    :href="route('admin.orders.index')"
                    :foot="$stats['customers'] . ' client(s) inscrit(s)'" />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat label="Chiffre d'affaires" :value="number_format($stats['revenue'], 2, ',', ' ') . ' DH'"
                    icon="bi-cash-coin" color="emerald" small="true"
                    foot="Commandes validees uniquement" />
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <x-stat label="En attente" :value="$stats['pending']" icon="bi-hourglass-split" color="amber"
                    :href="route('admin.orders.index', ['status' => 'pending'])"
                    :foot="'<i class=\'bi bi-arrow-right-short\'></i> A traiter'" />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat label="Validees" :value="$stats['validated']" icon="bi-check-circle" color="emerald"
                    :href="route('admin.orders.index', ['status' => 'validated'])"
                    foot="Commandes confirmees" />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat label="Annulees" :value="$stats['cancelled']" icon="bi-x-circle" color="rose"
                    :href="route('admin.orders.index', ['status' => 'cancelled'])"
                    foot="Stock restitue" />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat label="Alertes de stock" :value="$stats['stock_out'] + $stats['stock_low']"
                    icon="bi-exclamation-triangle" color="rose"
                    :href="route('admin.products.index', ['stock' => 'low'])"
                    :foot="$stats['stock_out'] . ' en rupture, ' . $stats['stock_low'] . ' faible(s)'" />
        </div>
    </div>

    {{-- ================= Graphiques ================= --}}
    <div class="row g-3 mb-4">

        {{-- Chiffre d'affaires mensuel : une seule serie, un seul axe --}}
        <div class="col-lg-8">
            <div class="ui-card h-100">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-graph-up"></i> Chiffre d'affaires des 6 derniers mois</h2>
                    <span class="chip chip--muted">Hors commandes annulees</span>
                </div>
                <div class="ui-card__body">
                    <div class="chart-box chart-box--tall">
                        <canvas id="revenueChart"
                                aria-label="Chiffre d'affaires mensuel des six derniers mois"
                                role="img"></canvas>
                    </div>

                    {{-- Vue tabulaire equivalente (accessibilite) --}}
                    <details class="mt-3">
                        <summary style="font-size:.82rem;color:var(--ink-500);cursor:pointer">
                            Afficher les donnees sous forme de tableau
                        </summary>
                        <div class="ui-table-wrap mt-2">
                            <table class="ui-table">
                                <thead>
                                    <tr><th>Mois</th><th class="text-end">Commandes</th><th class="text-end">Chiffre d'affaires</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($revenueChart['labels'] as $i => $label)
                                        <tr>
                                            <td class="cell-strong">{{ $label }}</td>
                                            <td class="text-end cell-num">{{ $revenueChart['orders'][$i] }}</td>
                                            <td class="text-end cell-num">@money($revenueChart['revenue'][$i])</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </details>
                </div>
            </div>
        </div>

        {{-- Repartition par statut : couleurs de statut + icone + libelle --}}
        <div class="col-lg-4">
            <div class="ui-card h-100">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-pie-chart"></i> Commandes par statut</h2>
                </div>
                <div class="ui-card__body">
                    <div class="chart-box chart-box--short">
                        <canvas id="statusChart" aria-label="Repartition des commandes par statut" role="img"></canvas>
                    </div>

                    {{-- Legende : icone + libelle + valeur (jamais la couleur seule) --}}
                    <div class="d-flex flex-column gap-2 mt-3">
                        @php
                            $statusMeta = [
                                'pending'   => ['En attente', 'bi-hourglass-split', '#fbb315', $stats['pending']],
                                'validated' => ['Validee',    'bi-check-circle',    '#0aac23', $stats['validated']],
                                'cancelled' => ['Annulee',    'bi-x-circle',        '#dc3c3d', $stats['cancelled']],
                            ];
                            $totalOrders = max(1, $stats['orders']);
                        @endphp

                        @foreach ($statusMeta as $key => [$label, $icon, $color, $count])
                            <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                               class="d-flex align-items-center gap-2 text-decoration-none">
                                <i class="bi {{ $icon }}" style="color:{{ $color }};font-size:1rem"></i>
                                <span style="font-size:.85rem;color:var(--ink-700);font-weight:600">{{ $label }}</span>
                                <span class="ms-auto" style="font-size:.85rem;font-weight:700;color:var(--ink-900)">
                                    {{ $count }}
                                </span>
                                <span style="font-size:.78rem;color:var(--ink-500);min-width:42px;text-align:right">
                                    {{ round($count / $totalOrders * 100) }} %
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">

        {{-- Produits par categorie --}}
        <div class="col-lg-6">
            <div class="ui-card h-100">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-bar-chart"></i> Produits par categorie</h2>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-soft btn-sm">
                        Voir tout <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="ui-card__body">
                    @if ($categoryChart->isEmpty())
                        <x-empty-state icon="bi-tags" title="Aucune categorie"
                                       text="Creez une categorie pour commencer a organiser le catalogue.">
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-accent btn-sm">
                                <i class="bi bi-plus-lg"></i> Ajouter une categorie
                            </a>
                        </x-empty-state>
                    @else
                        <div class="chart-box" style="height: {{ max(180, $categoryChart->count() * 42) }}px">
                            <canvas id="categoryChart" aria-label="Nombre de produits par categorie" role="img"></canvas>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Meilleures ventes --}}
        <div class="col-lg-6">
            <div class="ui-card h-100">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-trophy"></i> Produits les plus vendus</h2>
                    <span class="chip chip--muted">Top 5</span>
                </div>

                @if ($bestSellers->isEmpty())
                    <div class="ui-card__body">
                        <x-empty-state icon="bi-cart-x" title="Aucune vente enregistree"
                                       text="Les meilleures ventes apparaitront des la premiere commande." />
                    </div>
                @else
                    <div class="mini-list">
                        @foreach ($bestSellers as $i => $line)
                            @continue (! $line->product)
                            <div class="mini-item">
                                <span class="rank">{{ $i + 1 }}</span>
                                <img src="{{ $line->product->image_url }}" alt="" class="thumb">
                                <div class="min-w-0">
                                    <p class="mini-item__title">
                                        <a href="{{ route('admin.products.show', $line->product) }}"
                                           class="text-decoration-none" style="color:inherit">
                                            {{ Str::limit($line->product->name, 34) }}
                                        </a>
                                    </p>
                                    <p class="mini-item__sub">{{ $line->product->category?->name }}</p>
                                </div>
                                <div class="mini-item__value">
                                    <div style="font-weight:800;color:var(--ink-900);font-size:.92rem">{{ $line->sold }}</div>
                                    <div style="font-size:.74rem;color:var(--ink-500)">vendus</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3">

        {{-- Dernieres commandes --}}
        <div class="col-lg-7">
            <div class="ui-card h-100">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-clock-history"></i> Dernieres commandes</h2>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-soft btn-sm">
                        Toutes les commandes <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="ui-card__body">
                        <x-empty-state icon="bi-receipt" title="Aucune commande"
                                       text="Les commandes passees depuis la boutique s'afficheront ici." />
                    </div>
                @else
                    <div class="ui-table-wrap">
                        <table class="ui-table">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>Client</th>
                                    <th>Date</th>
                                    <th class="text-end">Montant</th>
                                    <th>Statut</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr>
                                        <td class="cell-strong">{{ $order->reference }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="avatar avatar--sm">{{ $order->user?->initials ?? '?' }}</span>
                                                <span>{{ Str::limit($order->customer_name, 18) }}</span>
                                            </div>
                                        </td>
                                        <td class="cell-muted">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                                        <td class="text-end cell-strong cell-num">@money($order->total)</td>
                                        <td><x-status-badge :order="$order" /></td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-icon btn-icon--accent"
                                               data-bs-toggle="tooltip" title="Voir le detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Alertes de stock --}}
        <div class="col-lg-5">
            <div class="ui-card h-100">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-exclamation-triangle"></i> Stocks a surveiller</h2>
                    <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="btn btn-soft btn-sm">
                        Voir <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                @if ($lowStock->isEmpty())
                    <div class="ui-card__body">
                        <x-empty-state icon="bi-check2-circle" title="Tous les stocks sont corrects"
                                       text="Aucun produit sous le seuil de 5 unites." />
                    </div>
                @else
                    <div class="mini-list">
                        @foreach ($lowStock as $product)
                            <div class="mini-item">
                                <img src="{{ $product->image_url }}" alt="" class="thumb">
                                <div class="min-w-0 flex-grow-1">
                                    <p class="mini-item__title">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="text-decoration-none" style="color:inherit">
                                            {{ Str::limit($product->name, 28) }}
                                        </a>
                                    </p>
                                    <p class="mini-item__sub">{{ $product->category?->name }}</p>
                                    <div class="meter mt-1" style="max-width:120px">
                                        <div class="meter__fill meter__fill--{{ $product->stock_class }}"
                                             style="width: {{ min(100, $product->quantity / 10 * 100) }}%"></div>
                                    </div>
                                </div>
                                <div class="mini-item__value">
                                    <span class="chip chip--{{ $product->stock_class }}">
                                        <i class="bi {{ $product->quantity <= 0 ? 'bi-x-circle' : 'bi-exclamation-triangle' }}"></i>
                                        {{ $product->quantity }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';

    if (typeof Chart === 'undefined') return;

    /* ------------------------------------------------------------------
     | Jetons graphiques : encre secondaire, grille discrete, surface
     * ----------------------------------------------------------------*/
    var INK        = '#191919';
    var INK_SOFT   = '#666666';
    var GRID       = '#e7e7e7';
    var AXIS       = '#c2c2c2';
    var SURFACE    = '#ffffff';
    var SERIES     = '#257de0';   // serie unique : bleu, emplacement 1
    var STATUS     = {
        pending:   '#fbb315',     // warning
        validated: '#0aac23',     // good
        cancelled: '#dc3c3d'      // critical
    };

    Chart.defaults.font.family = "'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = INK_SOFT;

    function money(v) {
        return new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
            .format(v) + ' DH';
    }

    var tooltipStyle = {
        backgroundColor: INK,
        titleColor: '#ffffff',
        bodyColor: '#efefef',
        padding: 11,
        cornerRadius: 8,
        displayColors: false,
        titleFont: { weight: '700', size: 12 },
        bodyFont: { size: 12 }
    };

    /* ------------------------------------------------------------------
     | Plugin : trait vertical de reperage sur le graphique en courbe
     * ----------------------------------------------------------------*/
    var crosshair = {
        id: 'crosshair',
        afterDatasetsDraw: function (chart) {
            var active = chart.tooltip && chart.tooltip.getActiveElements
                ? chart.tooltip.getActiveElements() : [];
            if (!active.length) return;

            var ctx = chart.ctx;
            var x = active[0].element.x;

            ctx.save();
            ctx.beginPath();
            ctx.moveTo(x, chart.chartArea.top);
            ctx.lineTo(x, chart.chartArea.bottom);
            ctx.lineWidth = 1;
            ctx.strokeStyle = AXIS;
            ctx.setLineDash([4, 4]);
            ctx.stroke();
            ctx.restore();
        }
    };

    /* ==================================================================
     | 1. Chiffre d'affaires mensuel (serie unique, un seul axe)
     * ================================================================*/
    var revenueEl = document.getElementById('revenueChart');

    if (revenueEl) {
        var labels  = @json($revenueChart['labels']);
        var revenue = @json($revenueChart['revenue']);
        var counts  = @json($revenueChart['orders']);

        var ctx = revenueEl.getContext('2d');
        var fill = ctx.createLinearGradient(0, 0, 0, 300);
        fill.addColorStop(0, 'rgba(37, 125, 224, .18)');
        fill.addColorStop(1, 'rgba(37, 125, 224, 0)');

        new Chart(revenueEl, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: "Chiffre d'affaires",
                    data: revenue,
                    borderColor: SERIES,
                    backgroundColor: fill,
                    borderWidth: 2,
                    fill: true,
                    tension: .35,
                    pointRadius: 0,
                    pointHoverRadius: 5,          // marqueur de 10 px au survol
                    pointHoverBackgroundColor: SERIES,
                    pointHoverBorderColor: SURFACE,
                    pointHoverBorderWidth: 2      // anneau de 2 px sur la surface
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },   // serie unique : pas de legende
                    tooltip: Object.assign({}, tooltipStyle, {
                        callbacks: {
                            title: function (items) { return items[0].label; },
                            label: function (item) {
                                return [
                                    "Chiffre d'affaires : " + money(item.parsed.y),
                                    'Commandes : ' + counts[item.dataIndex]
                                ];
                            }
                        }
                    })
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { color: AXIS },
                        ticks: { color: INK_SOFT }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: GRID, drawTicks: false },
                        border: { display: false },
                        ticks: {
                            color: INK_SOFT,
                            padding: 8,
                            callback: function (v) {
                                return v >= 1000 ? (v / 1000) + ' k' : v;
                            }
                        }
                    }
                }
            },
            plugins: [crosshair]
        });
    }

    /* ==================================================================
     | 2. Repartition par statut (palette de statut, legende HTML a cote)
     * ================================================================*/
    var statusEl = document.getElementById('statusChart');

    if (statusEl) {
        new Chart(statusEl, {
            type: 'doughnut',
            data: {
                labels: @json($statusChart['labels']),
                datasets: [{
                    data: @json($statusChart['data']),
                    backgroundColor: [STATUS.pending, STATUS.validated, STATUS.cancelled],
                    borderColor: SURFACE,
                    borderWidth: 2,              // ecart de 2 px entre les parts
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },  // legende HTML avec icone et libelle
                    tooltip: Object.assign({}, tooltipStyle, {
                        callbacks: {
                            label: function (item) {
                                var total = item.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                var pct = total ? Math.round(item.parsed / total * 100) : 0;
                                return item.label + ' : ' + item.parsed + ' (' + pct + ' %)';
                            }
                        }
                    })
                }
            }
        });
    }

    /* ==================================================================
     | 3. Produits par categorie (barres horizontales, serie unique)
     * ================================================================*/
    var categoryEl = document.getElementById('categoryChart');

    if (categoryEl) {
        new Chart(categoryEl, {
            type: 'bar',
            data: {
                labels: @json($categoryChart->pluck('name')),
                datasets: [{
                    label: 'Produits',
                    data: @json($categoryChart->pluck('products_count')),
                    backgroundColor: SERIES,
                    borderRadius: 4,            // extremite arrondie de 4 px
                    borderSkipped: 'start',     // ancree a la ligne de base
                    barThickness: 16,
                    maxBarThickness: 18
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { right: 28 } },
                plugins: {
                    legend: { display: false },
                    tooltip: Object.assign({}, tooltipStyle, {
                        callbacks: {
                            label: function (item) { return item.parsed.x + ' produit(s)'; }
                        }
                    })
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: GRID, drawTicks: false },
                        border: { display: false },
                        ticks: { color: INK_SOFT, precision: 0 }
                    },
                    y: {
                        grid: { display: false },
                        border: { color: AXIS },
                        ticks: { color: INK, font: { weight: '600' } }
                    }
                }
            },
            plugins: [{
                // Etiquette de valeur directement au bout de chaque barre.
                id: 'barValues',
                afterDatasetsDraw: function (chart) {
                    var ctx = chart.ctx;
                    ctx.save();
                    ctx.font = "600 12px 'Inter', system-ui, sans-serif";
                    ctx.fillStyle = INK;
                    ctx.textBaseline = 'middle';

                    chart.getDatasetMeta(0).data.forEach(function (bar, i) {
                        var value = chart.data.datasets[0].data[i];
                        ctx.fillText(value, bar.x + 8, bar.y);
                    });

                    ctx.restore();
                }
            }]
        });
    }
})();
</script>
@endpush
