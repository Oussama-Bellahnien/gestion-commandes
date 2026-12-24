<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Tableau de bord de l'administration.
 *
 * Toutes les valeurs affichees sont calculees en direct depuis MySQL :
 * aucune donnee n'est codee en dur.
 */
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        // --- Cartes statistiques -----------------------------------------
        $stats = [
            'products'   => Product::count(),
            'categories' => Category::count(),
            'orders'     => Order::count(),
            'pending'    => Order::where('status', Order::STATUS_PENDING)->count(),
            'validated'  => Order::where('status', Order::STATUS_VALIDATED)->count(),
            'cancelled'  => Order::where('status', Order::STATUS_CANCELLED)->count(),
            'customers'  => User::where('role', User::ROLE_USER)->count(),
            'revenue'    => (float) Order::where('status', Order::STATUS_VALIDATED)->sum('total'),
            'stock_out'  => Product::where('quantity', '<=', 0)->count(),
            'stock_low'  => Product::whereBetween('quantity', [1, 5])->count(),
        ];

        // --- Graphique 1 : chiffre d'affaires des 6 derniers mois --------
        $months  = collect(range(5, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonths($i));

        $monthly = Order::query()
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->where('created_at', '>=', $months->first())
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as period"),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('period')
            ->pluck('revenue', 'period');

        $monthlyCounts = Order::query()
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->where('created_at', '>=', $months->first())
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as period"),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('period')
            ->pluck('orders', 'period');

        $revenueChart = [
            'labels'  => $months->map(fn (Carbon $m) => ucfirst($m->translatedFormat('M Y')))->all(),
            'revenue' => $months->map(fn (Carbon $m) => round((float) ($monthly[$m->format('Y-m')] ?? 0), 2))->all(),
            'orders'  => $months->map(fn (Carbon $m) => (int) ($monthlyCounts[$m->format('Y-m')] ?? 0))->all(),
        ];

        // --- Graphique 2 : repartition des commandes par statut ----------
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusChart = [
            'labels' => array_values(Order::STATUSES),
            'data'   => array_map(
                fn ($key) => (int) ($statusCounts[$key] ?? 0),
                array_keys(Order::STATUSES)
            ),
        ];

        // --- Graphique 3 : nombre de produits par categorie --------------
        $categoryChart = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(8)
            ->get();

        // --- Tableaux de synthese ----------------------------------------
        $recentOrders = Order::with('user')
            ->latest()
            ->take(6)
            ->get();

        $lowStock = Product::with('category')
            ->where('quantity', '<=', 5)
            ->orderBy('quantity')
            ->take(6)
            ->get();

        // Produits les plus vendus (hors commandes annulees).
        $bestSellers = OrderProduct::query()
            ->select('product_id', DB::raw('SUM(order_product.quantity) as sold'))
            ->join('orders', 'orders.id', '=', 'order_product.order_id')
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->groupBy('product_id')
            ->orderByDesc('sold')
            ->take(5)
            ->with('product.category')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'revenueChart',
            'statusChart',
            'categoryChart',
            'recentOrders',
            'lowStock',
            'bestSellers'
        ));
    }
}
