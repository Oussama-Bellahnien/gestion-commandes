<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table "products".
 *
 * Chaque produit appartient a une seule categorie (cle etrangere category_id).
 * La suppression d'une categorie est interdite tant qu'elle contient des produits
 * (onDelete restrict), ce qui garantit l'integrite referentielle.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();           // chemin relatif dans storage/app/public
            $table->decimal('price', 10, 2);               // prix unitaire courant
            $table->unsignedInteger('quantity')->default(0); // stock disponible
            $table->boolean('is_active')->default(true);   // produit visible dans la boutique
            $table->timestamps();

            $table->index(['category_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
