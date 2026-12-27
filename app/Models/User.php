<?php

namespace App\Models;

use App\Support\AvatarImage;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

/**
 * Modele User.
 *
 * Deux roles sont geres par l'application :
 *  - admin : acces a l'espace d'administration (/admin/*) ;
 *  - user  : acces a la boutique et a la creation de commandes.
 *
 * Relation : 1 User --- 0..* Orders (hasMany).
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_USER  = 'user';

    /**
     * Attributs assignables en masse.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
    ];

    /**
     * Attributs caches lors de la serialisation.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed', // hachage automatique du mot de passe
        ];
    }

    /**
     * Les commandes passees par l'utilisateur.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * L'utilisateur est-il administrateur ?
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Initiales de l'utilisateur, utilisees comme texte de remplacement.
     */
    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name)) ?: [];

        return strtoupper(
            mb_substr($parts[0] ?? '?', 0, 1) . mb_substr($parts[1] ?? '', 0, 1)
        );
    }

    /**
     * URL de la photo de profil.
     *
     * Si l'utilisateur a televerse une photo et que le fichier existe
     * toujours, on renvoie son URL publique. Sinon on genere un avatar aux
     * initiales, encode en URI de donnees : l'image est donc toujours
     * disponible, meme pour un compte qui vient d'etre cree.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::disk('public')->url($this->avatar);
        }

        return AvatarImage::dataUri((string) $this->name, (string) $this->email);
    }

    /**
     * L'utilisateur a-t-il televerse sa propre photo ?
     */
    public function hasCustomAvatar(): bool
    {
        return (bool) $this->avatar && Storage::disk('public')->exists($this->avatar);
    }
}
