<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * CRUD complet des produits (espace administrateur),
 * y compris le televersement et la suppression des images.
 */
class ProductController extends Controller
{
    /** Dossier de stockage des images, sur le disque "public". */
    private const IMAGE_DIR = 'products';

    /**
     * Liste paginee avec recherche, filtre par categorie et filtre de stock.
     */
    public function index(Request $request): View
    {
        $search     = $request->string('search')->toString();
        $categoryId = $request->input('category');
        $stock      = $request->string('stock')->toString();

        $products = Product::with('category')
            ->search($search)
            ->ofCategory($categoryId)
            ->when($stock === 'out', fn ($q) => $q->where('quantity', '<=', 0))
            ->when($stock === 'low', fn ($q) => $q->whereBetween('quantity', [1, 5]))
            ->when($stock === 'in', fn ($q) => $q->where('quantity', '>', 5))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'search', 'categoryId', 'stock'));
    }

    /**
     * Formulaire d'ajout d'un produit.
     */
    public function create(): View
    {
        return view('admin.products.create', [
            'product'    => new Product(['is_active' => true, 'quantity' => 0, 'price' => 0]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Enregistre un nouveau produit (avec son image).
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Televersement de l'image dans storage/app/public/products.
        $data['image'] = $request->file('image')->store(self::IMAGE_DIR, 'public');

        $product = Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Le produit « {$product->name} » a ete ajoute.");
    }

    /**
     * Fiche detaillee d'un produit cote administration.
     */
    public function show(Product $product): View
    {
        $product->load('category');

        // Historique : commandes contenant ce produit.
        $orders = $product->orders()
            ->with('user')
            ->orderByDesc('orders.created_at')
            ->paginate(10);

        return view('admin.products.show', compact('product', 'orders'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Met a jour le produit. L'ancienne image est supprimee si remplacee.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $oldImage      = $product->image;
            $data['image'] = $request->file('image')->store(self::IMAGE_DIR, 'public');

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            unset($data['image']); // on conserve l'image existante
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Le produit « {$product->name} » a ete modifie.");
    }

    /**
     * Supprime le produit et son image.
     *
     * Un produit deja present dans une commande ne peut pas etre supprime
     * (contrainte restrictOnDelete) : on propose alors de le desactiver.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orders()->exists()) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', "« {$product->name} » figure dans des commandes existantes : desactivez-le plutot que de le supprimer.");
        }

        $name  = $product->name;
        $image = $product->image;

        try {
            $product->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', "Suppression impossible : « {$name} » est reference ailleurs dans la base.");
        }

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Le produit « {$name} » a ete supprime.");
    }

    /**
     * Active ou desactive rapidement un produit depuis la liste.
     */
    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        $state = $product->is_active ? 'active' : 'desactive';

        return back()->with('success', "Le produit « {$product->name} » a ete {$state}.");
    }
}
