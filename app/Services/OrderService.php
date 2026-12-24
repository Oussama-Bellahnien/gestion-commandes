<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Service de gestion des commandes.
 *
 * Toutes les operations qui touchent au stock sont encapsulees dans une
 * transaction SQL et verrouillent les lignes produits concernees
 * (SELECT ... FOR UPDATE) : deux clients qui commandent le dernier article
 * en meme temps ne peuvent pas passer tous les deux.
 *
 * Regle de stock retenue : le stock est decremente des la creation de la
 * commande (l'article est reserve). Si un administrateur annule la commande,
 * le stock est restitue ; s'il la reactive, le stock est repris.
 */
class OrderService
{
    public function __construct(private readonly CartService $cart)
    {
    }

    /**
     * Cree une commande a partir du panier en session.
     *
     * @param  array{customer_name: string, address: string, phone?: string|null}  $customer
     *
     * @throws RuntimeException si le panier est vide ou si le stock est insuffisant.
     */
    public function placeFromCart(User $user, array $customer): Order
    {
        $items = $this->cart->raw();

        if (empty($items)) {
            throw new RuntimeException('Votre panier est vide.');
        }

        $order = DB::transaction(function () use ($user, $customer, $items) {
            // Verrouillage des lignes produits pour la duree de la transaction.
            $products = Product::whereIn('id', array_keys($items))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = [];
            $total = 0.0;

            foreach ($items as $productId => $quantity) {
                $quantity = (int) $quantity;
                $product  = $products->get($productId);

                if (! $product) {
                    throw new RuntimeException("Un produit du panier n'existe plus.");
                }

                if (! $product->is_active) {
                    throw new RuntimeException("« {$product->name} » n'est plus disponible a la vente.");
                }

                // Verification du stock AVANT toute ecriture.
                if ($quantity > $product->quantity) {
                    throw new RuntimeException(
                        "Stock insuffisant pour « {$product->name} » : {$product->quantity} unite(s) disponible(s)."
                    );
                }

                $unitPrice = (float) $product->price;
                $total    += $unitPrice * $quantity;

                $lines[$product->id] = [
                    'quantity'   => $quantity,
                    'unit_price' => $unitPrice, // prix fige au moment de la commande
                ];
            }

            $order = Order::create([
                'user_id'       => $user->id,
                'reference'     => Order::nextReference(),
                'customer_name' => $customer['customer_name'],
                'address'       => $customer['address'],
                'phone'         => $customer['phone'] ?? null,
                'total'         => round($total, 2),
                'status'        => Order::STATUS_PENDING,
            ]);

            // Alimente la table pivot order_product.
            $order->products()->attach($lines);

            // Mise a jour du stock.
            foreach ($lines as $productId => $line) {
                Product::whereKey($productId)->decrement('quantity', $line['quantity']);
            }

            return $order;
        });

        // Le panier n'est vide qu'une fois la transaction validee.
        $this->cart->clear();

        return $order->load('products.category');
    }

    /**
     * Change le statut d'une commande et ajuste le stock en consequence.
     *
     * - vers "Annulee"        : le stock reserve est restitue ;
     * - depuis "Annulee"      : le stock est repris (echoue si indisponible) ;
     * - entre En attente/Validee : aucun mouvement de stock.
     *
     * @throws RuntimeException si la reprise du stock est impossible.
     */
    public function changeStatus(Order $order, string $newStatus): Order
    {
        if (! array_key_exists($newStatus, Order::STATUSES)) {
            throw new RuntimeException('Statut invalide.');
        }

        if ($order->status === $newStatus) {
            return $order;
        }

        return DB::transaction(function () use ($order, $newStatus) {
            $order->refresh()->load('lines');

            $wasCancelled = $order->status === Order::STATUS_CANCELLED;
            $willCancel   = $newStatus === Order::STATUS_CANCELLED;

            if ($willCancel && ! $wasCancelled) {
                // Restitution du stock.
                foreach ($order->lines as $line) {
                    Product::whereKey($line->product_id)->increment('quantity', $line->quantity);
                }
            }

            if ($wasCancelled && ! $willCancel) {
                // Reprise du stock : on verifie d'abord qu'il est disponible.
                $productIds = $order->lines->pluck('product_id')->all();
                $products   = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

                foreach ($order->lines as $line) {
                    $product = $products->get($line->product_id);

                    if (! $product) {
                        throw new RuntimeException("Un produit de cette commande n'existe plus.");
                    }

                    if ($line->quantity > $product->quantity) {
                        throw new RuntimeException(
                            "Reactivation impossible : stock insuffisant pour « {$product->name} » ({$product->quantity} disponible(s))."
                        );
                    }
                }

                foreach ($order->lines as $line) {
                    Product::whereKey($line->product_id)->decrement('quantity', $line->quantity);
                }
            }

            $order->update(['status' => $newStatus]);

            return $order;
        });
    }
}
