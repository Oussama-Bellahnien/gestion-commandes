<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Modele de pivot OrderProduct (table order_product).
 *
 * C'est la "ligne de commande" du diagramme de classes : elle relie une
 * commande a un produit et conserve la quantite commandee ainsi que le prix
 * unitaire fige au moment de l'achat.
 */
class OrderProduct extends Pivot
{
    protected $table = 'order_product';

    /** La table possede une cle primaire auto-incrementee. */
    public $incrementing = true;

    public $timestamps = true;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity'   => 'integer',
            'unit_price' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Sous-total de la ligne : quantite x prix unitaire. */
    public function getSubtotalAttribute(): float
    {
        return (float) $this->unit_price * (int) $this->quantity;
    }
}
