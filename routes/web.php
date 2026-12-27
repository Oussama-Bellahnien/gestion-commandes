<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\OrderController as ShopOrderController;
use App\Http\Controllers\Shop\ProductController as ShopProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web
|--------------------------------------------------------------------------
|
| Quatre ensembles de routes :
|   1. Authentification   : connexion, inscription, deconnexion ;
|   2. Boutique publique  : accueil, catalogue, fiche produit ;
|   3. Espace connecte    : profil, panier et commandes (middleware "auth") ;
|   4. Administration     : /admin/* (middlewares "auth" + "admin").
|
*/

/* -------------------------------------------------------------------------
 | 1. Authentification
 * -----------------------------------------------------------------------*/

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');

    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/* -------------------------------------------------------------------------
 | 2. Boutique (consultation publique)
 * -----------------------------------------------------------------------*/

Route::get('/', HomeController::class)->name('shop.home');

Route::get('/produits', [ShopProductController::class, 'index'])->name('shop.products.index');
Route::get('/produits/{product}', [ShopProductController::class, 'show'])->name('shop.products.show');

// Page de filtrage des produits par categorie.
Route::get('/categories/{category}', [ShopProductController::class, 'index'])->name('shop.categories.show');

/* -------------------------------------------------------------------------
 | 3. Espace authentifie : profil, panier et commandes
 * -----------------------------------------------------------------------*/

Route::middleware('auth')->group(function () {

    // Profil de l'utilisateur connecte (administrateur comme client)
    Route::prefix('profil')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/avatar', [ProfileController::class, 'destroyAvatar'])->name('avatar.destroy');
    });

    // Panier
    Route::prefix('panier')->name('shop.cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/ajouter/{product}', [CartController::class, 'add'])->name('add');
        Route::patch('/modifier/{product}', [CartController::class, 'update'])->name('update');
        Route::delete('/retirer/{product}', [CartController::class, 'remove'])->name('remove');
        Route::delete('/vider', [CartController::class, 'clear'])->name('clear');
    });

    // Commandes du client
    Route::prefix('commandes')->name('shop.orders.')->group(function () {
        Route::get('/', [ShopOrderController::class, 'index'])->name('index');
        Route::get('/nouvelle', [ShopOrderController::class, 'create'])->name('create');
        Route::post('/', [ShopOrderController::class, 'store'])->name('store');
        Route::get('/{order}/confirmation', [ShopOrderController::class, 'confirmation'])->name('confirmation');
        Route::get('/{order}', [ShopOrderController::class, 'show'])->name('show');
    });
});

/* -------------------------------------------------------------------------
 | 4. Espace administrateur
 * -----------------------------------------------------------------------*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Tableau de bord
        Route::get('/', DashboardController::class)->name('dashboard');

        // CRUD des categories
        Route::resource('categories', AdminCategoryController::class)
            ->parameters(['categories' => 'category']);

        // CRUD des produits (+ activation / desactivation rapide)
        Route::resource('products', AdminProductController::class)
            ->parameters(['products' => 'product']);
        Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggle'])
            ->name('products.toggle');

        // Commandes : consultation, filtrage et changement de statut
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.status');
    });
