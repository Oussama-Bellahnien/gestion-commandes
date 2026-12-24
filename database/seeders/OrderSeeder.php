<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Commandes de demonstration reparties sur les six derniers mois,
 * afin d'alimenter les statistiques et les graphiques du tableau de bord.
 *
 * Les commandes "En attente" et "Validee" consomment reellement du stock,
 * exactement comme une commande passee depuis la boutique ; les commandes
 * "Annulee" n'en consomment pas.
 */
class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', User::ROLE_USER)->get();
        $products  = Product::where('quantity', '>', 0)->get();

        if ($customers->isEmpty() || $products->isEmpty()) {
            $this->command?->warn('OrderSeeder ignore : aucun client ou aucun produit en stock.');

            return;
        }

        $addresses = [
            "12 rue Moulay Ismail, Gueliz, Marrakech",
            "45 avenue Mohammed V, Hivernage, Marrakech",
            "8 lotissement Al Massar, route de Safi, Marrakech",
            "23 boulevard Zerktouni, Maarif, Casablanca",
            "7 rue Oukaimeden, Agdal, Rabat",
        ];

        $statuses = [
            Order::STATUS_VALIDATED,
            Order::STATUS_VALIDATED,
            Order::STATUS_VALIDATED,
            Order::STATUS_PENDING,
            Order::STATUS_PENDING,
            Order::STATUS_CANCELLED,
        ];

        // 18 commandes reparties sur six mois.
        for ($i = 0; $i < 18; $i++) {
            $customer = $customers->random();
            $status   = $statuses[$i % count($statuses)];
            $date     = now()
                ->subMonths(5 - intdiv($i, 3))
                ->startOfMonth()
                ->addDays(random_int(0, 26))
                ->addHours(random_int(8, 19));

            DB::transaction(function () use ($customer, $status, $date, $addresses, $i) {
                // Deux a quatre produits differents, encore en stock.
                $picked = Product::where('quantity', '>', 0)
                    ->where('is_active', true)
                    ->inRandomOrder()
                    ->take(random_int(2, 4))
                    ->lockForUpdate()
                    ->get();

                if ($picked->isEmpty()) {
                    return;
                }

                $lines = [];
                $total = 0.0;

                foreach ($picked as $product) {
                    $quantity = min(random_int(1, 3), (int) $product->quantity);

                    if ($quantity < 1) {
                        continue;
                    }

                    $unitPrice = (float) $product->price;
                    $total    += $unitPrice * $quantity;

                    $lines[$product->id] = [
                        'quantity'   => $quantity,
                        'unit_price' => $unitPrice,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ];
                }

                if (empty($lines)) {
                    return;
                }

                $order = Order::create([
                    'user_id'       => $customer->id,
                    'reference'     => Order::nextReference(),
                    'customer_name' => $customer->name,
                    'address'       => $addresses[$i % count($addresses)],
                    'phone'         => '06' . random_int(10000000, 99999999),
                    'total'         => round($total, 2),
                    'status'        => $status,
                ]);

                // Les dates de creation sont forcees pour alimenter les graphiques.
                $order->forceFill(['created_at' => $date, 'updated_at' => $date])->save();

                $order->products()->attach($lines);

                // Une commande annulee ne consomme pas de stock.
                if ($status !== Order::STATUS_CANCELLED) {
                    foreach ($lines as $productId => $line) {
                        Product::whereKey($productId)->decrement('quantity', $line['quantity']);
                    }
                }
            });
        }
    }
}
