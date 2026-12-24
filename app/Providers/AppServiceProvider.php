<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Enregistrement des services applicatifs.
     */
    public function register(): void
    {
        // Le panier est unique pour toute la duree de la requete.
        $this->app->singleton(CartService::class);
    }

    /**
     * Amorcage des services applicatifs.
     */
    public function boot(): void
    {
        /**
         * Longueur par defaut des colonnes "string".
         *
         * MariaDB < 10.2 et MySQL < 5.7.7 limitent une cle d'index a 767 octets.
         * En utf8mb4 (4 octets par caractere), un VARCHAR(255) unique depasse
         * cette limite : 255 x 4 = 1020 octets. On abaisse donc la longueur par
         * defaut a 191 caracteres (191 x 4 = 764 octets), ce qui reste largement
         * suffisant pour les e-mails, noms et slugs de l'application.
         */
        Schema::defaultStringLength(191);

        // Pagination au format Bootstrap 5.
        Paginator::useBootstrapFive();

        // Dates affichees en francais.
        Carbon::setLocale('fr');

        /**
         * Directive @money : formate un montant en dirhams.
         * Exemple : @money($product->price)  =>  1 250,00 DH
         */
        Blade::directive('money', function (string $expression) {
            return "<?php echo number_format((float) ({$expression}), 2, ',', ' ') . ' DH'; ?>";
        });

        // Le nombre d'articles du panier est disponible dans toutes les vues.
        View::composer('*', function ($view) {
            $view->with('cartCount', app(CartService::class)->count());
        });

        // Compteurs affiches dans la barre laterale de l'administration.
        View::composer('layouts.admin', function ($view) {
            $view->with('sidebarCounts', [
                'products'   => Product::count(),
                'categories' => Category::count(),
                'orders'     => Order::count(),
                'pending'    => Order::where('status', Order::STATUS_PENDING)->count(),
            ]);
        });
    }
}
