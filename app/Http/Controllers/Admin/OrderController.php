<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

/**
 * Gestion des commandes cote administrateur :
 * consultation, filtrage par statut et changement de statut.
 */
class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orders)
    {
    }

    /**
     * Liste des commandes avec filtre par statut et recherche.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $orders = Order::with('user')
            ->withCount('lines')
            ->status($status)
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Compteurs affiches sur les onglets de filtrage.
        $counts = [
            ''                        => Order::count(),
            Order::STATUS_PENDING     => Order::where('status', Order::STATUS_PENDING)->count(),
            Order::STATUS_VALIDATED   => Order::where('status', Order::STATUS_VALIDATED)->count(),
            Order::STATUS_CANCELLED   => Order::where('status', Order::STATUS_CANCELLED)->count(),
        ];

        return view('admin.orders.index', compact('orders', 'status', 'search', 'counts'));
    }

    /**
     * Detail d'une commande : client, adresse, lignes et montant total.
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'lines.product.category']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Modifie le statut d'une commande.
     * Le stock est restitue ou repris par le service selon le nouveau statut.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ], [
            'status.in' => 'Statut invalide.',
        ]);

        try {
            $this->orders->changeStatus($order, $validated['status']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            "La commande {$order->reference} est desormais au statut « " . Order::STATUSES[$validated['status']] . " »."
        );
    }
}
