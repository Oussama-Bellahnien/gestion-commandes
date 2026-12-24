<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Panier du client : ajout, modification des quantites, suppression.
 *
 * Le panier vit en session ; les prix et les stocks sont systematiquement
 * relus depuis MySQL par le CartService.
 */
class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    /**
     * Affiche le panier.
     */
    public function index(): View
    {
        return view('shop.cart.index', [
            'lines'    => $this->cart->lines(),
            'total'    => $this->cart->total(),
            'count'    => $this->cart->count(),
            'problems' => $this->cart->problems(),
        ]);
    }

    /**
     * Ajoute un produit au panier.
     */
    public function add(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ], [
            'quantity.min' => 'La quantite doit etre au moins egale a 1.',
        ]);

        $result = $this->cart->add($product, (int) ($validated['quantity'] ?? 1));

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Met a jour la quantite d'une ligne du panier.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:1000'],
        ]);

        $result = $this->cart->update($product, (int) $validated['quantity']);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Retire un produit du panier.
     */
    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return back()->with('success', "« {$product->name} » a ete retire du panier.");
    }

    /**
     * Vide entierement le panier.
     */
    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return back()->with('success', 'Votre panier a ete vide.');
    }
}
