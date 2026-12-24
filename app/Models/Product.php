<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Modele Product.
 *
 * Relations :
 *  - Product belongsTo Category     (un produit appartient a une categorie) ;
 *  - Product belongsToMany Order    (un produit peut figurer dans plusieurs commandes),
 *    via la table pivot order_product qui porte quantity et unit_price.
 */
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'price',
        'quantity',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price'     => 'decimal:2',
            'quantity'  => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (blank($product->slug) || $product->isDirty('name')) {
                $product->slug = static::uniqueSlug($product->name, $product->id);
            }
        });
    }

    protected static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produit';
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
     * La categorie du produit.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Les commandes dans lesquelles ce produit apparait.
     * Le pivot transporte la quantite commandee et le prix unitaire fige.
     */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class)
            ->using(OrderProduct::class)
            ->withPivot('quantity', 'unit_price')
            ->withTimestamps();
    }

    /* ---------------------------------------------------------------------
     | Scopes de requete
     * -------------------------------------------------------------------*/

    /** Produits visibles dans la boutique. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Produits encore en stock. */
    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0);
    }

    /** Recherche simple sur le nom et la description. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', '%' . $term . '%')
              ->orWhere('description', 'like', '%' . $term . '%');
        });
    }

    /** Filtre par categorie. */
    public function scopeOfCategory(Builder $query, int|string|null $categoryId): Builder
    {
        if (blank($categoryId)) {
            return $query;
        }

        return $query->where('category_id', $categoryId);
    }

    /* ---------------------------------------------------------------------
     | Accesseurs utilitaires
     * -------------------------------------------------------------------*/

    /** URL publique de l'image (ou image par defaut si absente). */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::url($this->image);
        }

        return asset('images/placeholder.svg');
    }

    /** Le produit est-il disponible a la vente ? */
    public function getIsAvailableAttribute(): bool
    {
        return $this->is_active && $this->quantity > 0;
    }

    /** Etiquette d'etat du stock utilisee dans les vues. */
    public function getStockLabelAttribute(): string
    {
        return match (true) {
            $this->quantity <= 0 => 'Rupture de stock',
            $this->quantity <= 5 => 'Stock faible',
            default              => 'En stock',
        };
    }

    /** Classe CSS du badge de stock. */
    public function getStockClassAttribute(): string
    {
        return match (true) {
            $this->quantity <= 0 => 'danger',
            $this->quantity <= 5 => 'warning',
            default              => 'success',
        };
    }
}
