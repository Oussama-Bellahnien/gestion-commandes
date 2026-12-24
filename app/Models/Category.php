<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Modele Category.
 *
 * Relation : 1 Category --- 0..* Products (hasMany).
 * Une categorie peut contenir plusieurs produits ;
 * un produit appartient a une seule categorie.
 */
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Genere automatiquement le slug a partir du nom, a la creation
     * comme a la modification.
     */
    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (blank($category->slug) || $category->isDirty('name')) {
                $category->slug = static::uniqueSlug($category->name, $category->id);
            }
        });
    }

    /**
     * Construit un slug unique (gestion des doublons : "informatique-2").
     */
    protected static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'categorie';
        $slug = $base;
        $i    = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /**
     * Les produits appartenant a cette categorie.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Une categorie ne peut etre supprimee que si elle ne contient aucun produit.
     */
    public function isDeletable(): bool
    {
        return $this->products()->count() === 0;
    }
}
