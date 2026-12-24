<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modele Order.
 *
 * Relations :
 *  - Order belongsTo User           (une commande appartient a un utilisateur) ;
 *  - Order belongsToMany Product    (une commande contient plusieurs produits),
 *    via la table pivot order_product (quantity, unit_price) ;
 *  - Order hasMany OrderProduct     (acces direct aux lignes de commande).
 */
class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING   = 'pending';
    public const STATUS_VALIDATED = 'validated';
    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Libelles francais des statuts, utilises dans les vues et les filtres.
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_PENDING   => 'En attente',
        self::STATUS_VALIDATED => 'Validee',
        self::STATUS_CANCELLED => 'Annulee',
    ];

    protected $fillable = [
        'user_id',
        'reference',
        'customer_name',
        'address',
        'phone',
        'total',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total'      => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * L'utilisateur qui a passe la commande.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Les produits de la commande (Many-to-Many avec donnees de pivot).
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->using(OrderProduct::class)
            ->withPivot('quantity', 'unit_price')
            ->withTimestamps();
    }

    /**
     * Les lignes de commande, vues comme des enregistrements a part entiere.
     */
    public function lines(): HasMany
    {
        return $this->hasMany(OrderProduct::class);
    }

    /* ---------------------------------------------------------------------
     | Scopes
     * -------------------------------------------------------------------*/

    /** Filtre par statut (ignore si le statut est vide ou inconnu). */
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (blank($status) || ! array_key_exists($status, self::STATUSES)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    /** Recherche sur la reference, le nom du client ou l'adresse. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('reference', 'like', '%' . $term . '%')
              ->orWhere('customer_name', 'like', '%' . $term . '%')
              ->orWhere('address', 'like', '%' . $term . '%');
        });
    }

    /* ---------------------------------------------------------------------
     | Accesseurs
     * -------------------------------------------------------------------*/

    /** Libelle francais du statut. */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Couleur Bootstrap associee au statut. */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_VALIDATED => 'success',
            self::STATUS_CANCELLED => 'danger',
            default                => 'warning',
        };
    }

    /** Icone Bootstrap Icons associee au statut. */
    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_VALIDATED => 'bi-check-circle',
            self::STATUS_CANCELLED => 'bi-x-circle',
            default                => 'bi-hourglass-split',
        };
    }

    /** Nombre total d'articles (somme des quantites). */
    public function getItemsCountAttribute(): int
    {
        return (int) $this->products->sum(fn (Product $p) => $p->pivot->quantity);
    }

    /**
     * Genere la prochaine reference lisible : CMD-2026-0001.
     */
    public static function nextReference(): string
    {
        $year   = now()->format('Y');
        $prefix = 'CMD-' . $year . '-';

        $last = static::where('reference', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('reference');

        $number = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
