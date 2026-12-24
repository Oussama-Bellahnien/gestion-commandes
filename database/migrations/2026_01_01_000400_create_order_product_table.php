<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table pivot "order_product" (relation Many-to-Many entre orders et products).
 *
 * Elle porte des donnees supplementaires :
 *  - quantity   : quantite commandee pour ce produit ;
 *  - unit_price : prix unitaire FIGE au moment de la commande
 *                 (si le prix du produit change plus tard, l'historique reste juste).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->timestamps();

            // Un produit n'apparait qu'une seule fois par commande (ses quantites sont cumulees).
            $table->unique(['order_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_product');
    }
};
