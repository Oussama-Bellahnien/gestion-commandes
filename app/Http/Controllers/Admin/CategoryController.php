<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD complet des categories (espace administrateur).
 */
class CategoryController extends Controller
{
    /**
     * Liste paginee des categories, avec le nombre de produits de chacune.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $categories = Category::withCount('products')
            ->when($search, fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    /**
     * Formulaire d'ajout d'une categorie.
     */
    public function create(): View
    {
        return view('admin.categories.create', ['category' => new Category()]);
    }

    /**
     * Enregistre une nouvelle categorie.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "La categorie « {$category->name} » a ete creee.");
    }

    /**
     * Detail d'une categorie : ses produits associes.
     */
    public function show(Category $category): View
    {
        $products = $category->products()
            ->with('category')
            ->orderBy('name')
            ->paginate(12);

        return view('admin.categories.show', compact('category', 'products'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Met a jour la categorie.
     */
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "La categorie « {$category->name} » a ete modifiee.");
    }

    /**
     * Supprime la categorie, sauf si elle contient encore des produits
     * (l'integrite referentielle de MySQL l'interdit egalement).
     */
    public function destroy(Category $category): RedirectResponse
    {
        if (! $category->isDeletable()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', "Impossible de supprimer « {$category->name} » : des produits y sont rattaches.");
        }

        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "La categorie « {$name} » a ete supprimee.");
    }
}
