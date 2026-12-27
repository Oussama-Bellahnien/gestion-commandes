<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Gestion du compte de l'utilisateur connecte : identite, mot de passe et
 * photo de profil. Accessible aux administrateurs comme aux clients, chacun
 * ne pouvant modifier que son propre compte (on part toujours de
 * $request->user(), jamais d'un identifiant recu du formulaire).
 */
class ProfileController extends Controller
{
    /** Dossier des photos de profil sur le disque public. */
    private const AVATAR_DIR = 'avatars';

    /**
     * Formulaire « Mon profil ».
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Enregistrement des modifications.
     */
    public function update(ProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        // Nouvelle photo : on stocke le fichier puis on supprime l'ancien.
        if ($request->hasFile('avatar')) {
            $previous = $user->avatar;

            $user->avatar = $request->file('avatar')->store(self::AVATAR_DIR, 'public');

            if ($previous) {
                Storage::disk('public')->delete($previous);
            }
        }

        $user->name  = $data['name'];
        $user->email = $data['email'];

        // Le mot de passe n'est remplace que s'il a ete saisi.
        if (! empty($data['password'])) {
            $user->password = $data['password']; // hachage automatique (cast "hashed")
        }

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Votre profil a ete mis a jour.');
    }

    /**
     * Suppression de la photo televersee : l'avatar genere aux initiales
     * reprend automatiquement sa place.
     */
    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasCustomAvatar()) {
            return redirect()
                ->route('profile.edit')
                ->with('error', 'Aucune photo de profil a supprimer.');
        }

        Storage::disk('public')->delete($user->avatar);

        $user->avatar = null;
        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Votre photo de profil a ete supprimee.');
    }
}
