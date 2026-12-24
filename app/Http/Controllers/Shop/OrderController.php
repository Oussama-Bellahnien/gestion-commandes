<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Throwable;

/**
 * Passage de commande cote client : formulaire, enregistrement,
 * page de confirmation et historique personnel.
 */
class OrderController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly OrderService $orders,
    ) {
    }

    /**
     * Formulaire de creation d'une commande (informations de livraison).
     */
    public function create(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()
                ->route('shop.products.index')
                ->with('error', 'Votre panier est vide : ajoutez des produits avant de commander.');
        }

        return view('shop.orders.create', [
            'lines'    => $this->cart->lines(),
            'total'    => $this->cart->total(),
            'count'    => $this->cart->count(),
            'problems' => $this->cart->problems(),
        ]);
    }

    /**
     * Enregistre la commande (transaction SQL + mise a jour du stock).
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()
                ->route('shop.products.index')
                ->with('error', 'Votre panier est vide.');
        }

        // Dernier controle de disponibilite avant d'ouvrir la transaction.
        if (! $this->cart->isPurchasable()) {
            return redirect()
                ->route('shop.cart.index')
                ->with('error', implode(' ', $this->cart->problems()));
        }

        try {
            $order = $this->orders->placeFromCart($request->user(), $request->validated());
        } catch (RuntimeException $e) {
            // Erreur metier previsible (stock insuffisant, produit retire...).
            return redirect()
                ->route('shop.cart.index')
                ->with('error', $e->getMessage());
        } catch (Throwable $e) {
            // Erreur technique : la transaction a ete annulee, rien n'a ete ecrit.
            Log::error('Echec de creation de commande', ['exception' => $e]);

            return redirect()
                ->route('shop.cart.index')
                ->with('error', "Une erreur technique est survenue, votre commande n'a pas ete enregistree.");
        }

        return redirect()
            ->route('shop.orders.confirmation', $order)
            ->with('success', 'Votre commande a bien ete enregistree.');
    }

    /**
     * Page de confirmation de commande.
     */
    public function confirmation(Order $order): View
    {
        $this->authorizeOwner($order);

        $order->load('lines.product.category');

        return view('shop.orders.confirmation', compact('order'));
    }

    /**
     * Historique des commandes du client connecte.
     */
    public function index(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->withCount('lines')
            ->latest()
            ->paginate(10);

        return view('shop.orders.index', compact('orders'));
    }

    /**
     * Detail d'une commande du client connecte.
     */
    public function show(Order $order): View
    {
        $this->authorizeOwner($order);

        $order->load('lines.product.category');

        return view('shop.orders.show', compact('order'));
    }

    /**
     * Interdit la consultation de la commande d'un autre utilisateur.
     * L'administrateur garde un acces en lecture.
     */
    protected function authorizeOwner(Order $order): void
    {
        $user = auth()->user();

        if ($order->user_id !== $user->id && ! $user->isAdmin()) {
            throw new AccessDeniedHttpException("Cette commande ne vous appartient pas.");
        }
    }
}
