<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

/**
 * Service de gestion du panier.
 *
 * Le panier est stocke en session sous la forme [product_id => quantite].
 * Les prix et les libelles ne sont jamais stockes en session : ils sont
 * toujours relus depuis la base de donnees, ce qui evite toute donnee
 * perimee ou falsifiee cote client.
 */
class CartService
{
    /** Cle de session du panier. */
    public const SESSION_KEY = 'cart';

    /**
     * Contenu brut du panier : [product_id => quantite].
     *
     * @return array<int, int>
     */
    public function raw(): array
    {
        return array_filter(
            (array) Session::get(self::SESSION_KEY, []),
            fn ($qty) => (int) $qty > 0
        );
    }

    /**
     * Enregistre le panier brut en session.
     *
     * @param array<int, int> $items
     */
    protected function save(array $items): void
    {
        Session::put(self::SESSION_KEY, array_filter($items, fn ($qty) => (int) $qty > 0));
    }

    /**
     * Ajoute un produit au panier (cumule la quantite si deja present).
     * La quantite est plafonnee au stock reellement disponible.
     *
     * @return array{ok: bool, message: string}
     */
    public function add(Product $product, int $quantity = 1): array
    {
        if (! $product->is_active) {
            return ['ok' => false, 'message' => "Ce produit n'est plus disponible a la vente."];
        }

        if ($product->quantity <= 0) {
            return ['ok' => false, 'message' => "« {$product->name} » est en rupture de stock."];
        }

        $items   = $this->raw();
        $current = (int) ($items[$product->id] ?? 0);
        $wanted  = $current + max(1, $quantity);

        if ($wanted > $product->quantity) {
            $wanted  = $product->quantity;
            $items[$product->id] = $wanted;
            $this->save($items);

            return [
                'ok'      => false,
                'message' => "Stock insuffisant : seulement {$product->quantity} unite(s) de « {$product->name} » disponible(s).",
            ];
        }

        $items[$product->id] = $wanted;
        $this->save($items);

        return ['ok' => true, 'message' => "« {$product->name} » a ete ajoute au panier."];
    }

    /**
     * Met a jour la quantite d'un produit. Une quantite <= 0 le retire.
     *
     * @return array{ok: bool, message: string}
     */
    public function update(Product $product, int $quantity): array
    {
        $items = $this->raw();

        if ($quantity <= 0) {
            unset($items[$product->id]);
            $this->save($items);

            return ['ok' => true, 'message' => "« {$product->name} » a ete retire du panier."];
        }

        if ($quantity > $product->quantity) {
            $items[$product->id] = $product->quantity;
            $this->save($items);

            return [
                'ok'      => false,
                'message' => "Quantite ajustee : seulement {$product->quantity} unite(s) de « {$product->name} » en stock.",
            ];
        }

        $items[$product->id] = $quantity;
        $this->save($items);

        return ['ok' => true, 'message' => 'Panier mis a jour.'];
    }

    /**
     * Retire un produit du panier.
     */
    public function remove(Product $product): void
    {
        $items = $this->raw();
        unset($items[$product->id]);
        $this->save($items);
    }

    /**
     * Vide completement le panier.
     */
    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * Lignes detaillees du panier, enrichies depuis la base de donnees.
     *
     * Chaque ligne contient : product, quantity, unit_price, subtotal,
     * ainsi que les indicateurs de disponibilite du stock.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function lines(): Collection
    {
        $items = $this->raw();

        if (empty($items)) {
            return collect();
        }

        $products = Product::with('category')
            ->whereIn('id', array_keys($items))
            ->get()
            ->keyBy('id');

        // Nettoie les produits supprimes entre-temps.
        $missing = array_diff(array_keys($items), $products->keys()->all());
        if (! empty($missing)) {
            foreach ($missing as $id) {
                unset($items[$id]);
            }
            $this->save($items);
        }

        return collect($items)
            ->filter(fn ($qty, $id) => $products->has($id))
            ->map(function ($qty, $id) use ($products) {
                /** @var Product $product */
                $product  = $products[$id];
                $quantity = (int) $qty;

                return [
                    'product'     => $product,
                    'quantity'    => $quantity,
                    'unit_price'  => (float) $product->price,
                    'subtotal'    => round((float) $product->price * $quantity, 2),
                    'in_stock'    => $product->quantity >= $quantity,
                    'stock_left'  => (int) $product->quantity,
                    'purchasable' => $product->is_active && $product->quantity >= $quantity,
                ];
            })
            ->values();
    }

    /** Nombre total d'articles dans le panier (somme des quantites). */
    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    /** Montant total du panier, recalcule depuis les prix en base. */
    public function total(): float
    {
        return round((float) $this->lines()->sum('subtotal'), 2);
    }

    /** Le panier est-il vide ? */
    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    /**
     * Toutes les lignes sont-elles commandables (actives et en stock) ?
     */
    public function isPurchasable(): bool
    {
        $lines = $this->lines();

        return $lines->isNotEmpty() && $lines->every(fn ($line) => $line['purchasable']);
    }

    /**
     * Messages d'erreur sur les lignes non commandables.
     *
     * @return array<int, string>
     */
    public function problems(): array
    {
        return $this->lines()
            ->reject(fn ($line) => $line['purchasable'])
            ->map(function ($line) {
                /** @var Product $product */
                $product = $line['product'];

                if (! $product->is_active) {
                    return "« {$product->name} » n'est plus disponible a la vente.";
                }

                return "« {$product->name} » : {$line['stock_left']} unite(s) en stock pour {$line['quantity']} demandee(s).";
            })
            ->values()
            ->all();
    }
}
