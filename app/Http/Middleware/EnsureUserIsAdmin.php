<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware "admin".
 *
 * Protege toutes les routes du groupe /admin : seul un utilisateur
 * authentifie dont le role vaut "admin" peut y acceder. Les autres sont
 * renvoyes vers la boutique avec un message d'erreur (403 pour les requetes
 * non navigables).
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->isAdmin()) {
            abort(403, "Acces reserve aux administrateurs.");
        }

        return $next($request);
    }
}
