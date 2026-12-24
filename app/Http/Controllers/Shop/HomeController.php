<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

/**
 * Page d'accueil de la boutique.
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Categories mises en avant, avec le nombre de produits disponibles.
        $categories = Category::withCount(['products' => fn ($q) => $q->active()])
            ->having('products_count', '>', 0)
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        // Nouveautes et produits en vedette, lus en base (aucune donnee statique).
        $latest = Product::with('category')
            ->active()
            ->latest()
            ->take(8)
            ->get();

        $featured = Product::with('category')
            ->active()
            ->inStock()
            ->orderByDesc('quantity')
            ->take(4)
            ->get();

        $stats = [
            'products'   => Product::active()->count(),
            'categories' => Category::count(),
        ];

        return view('shop.home', compact('categories', 'latest', 'featured', 'stats'));
    }
}
