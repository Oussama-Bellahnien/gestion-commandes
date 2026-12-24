<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table "orders".
 *
 * Une commande appartient a un utilisateur (User hasMany Order / Order belongsTo User).
 * Le montant total est calcule automatiquement par l'application lors de la validation
 * du panier, a partir des lignes de la table pivot order_product.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('reference')->unique();      // reference lisible : CMD-2026-0001
            $table->string('customer_name');            // nom du client saisi a la commande
            $table->text('address');                    // adresse de livraison
            $table->string('phone', 30)->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('status', ['pending', 'validated', 'cancelled'])
                ->default('pending')
                ->index();
            $table->timestamps();                        // created_at = date de commande
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
