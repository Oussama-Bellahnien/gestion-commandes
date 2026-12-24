<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Catalogue de la boutique : liste, recherche, filtrage et fiche produit.
 */
class ProductController extends Controller
{
    /**
     * Liste des produits avec recherche, filtre par categorie et tri.
     *
     * La meme action sert la page "liste des produits" et la page
     * "filtrage par categorie" (route /categories/{category}).
     */
    public function index(Request $request, ?Category $category = null): View
    {
        $search     = $request->string('search')->toString();
        $categoryId = $category?->id ?? $request->input('category');
        $sort       = $request->string('sort')->toString() ?: 'recent';
        $inStock    = $request->boolean('in_stock');

        $products = Product::with('category')
            ->active()
            ->search($search)
            ->ofCategory($categoryId)
            ->when($inStock, fn ($q) => $q->inStock())
            ->when($sort === 'price_asc', fn ($q) => $q->orderBy('price'))
            ->when($sort === 'price_desc', fn ($q) => $q->orderByDesc('price'))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->when($sort === 'recent', fn ($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        return view('shop.products.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'sort',
            'inStock',
            'category'
        ));
    }

    /**
     * Fiche detaillee d'un produit : image, nom, prix, stock, categorie.
     */
    public function show(Product $product): View
    {
        // Un produit desactive n'est pas consultable dans la boutique.
        if (! $product->is_active) {
            throw new NotFoundHttpException("Ce produit n'est pas disponible.");
        }

        $product->load('category');

        // Suggestions : autres produits de la meme categorie.
        $related = Product::with('category')
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->take(4)
            ->get();

        return view('shop.products.show', compact('product', 'related'));
    }
}
