<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Authentification : connexion, inscription et deconnexion.
 *
 * Apres connexion, l'utilisateur est redirige vers l'espace correspondant
 * a son role : tableau de bord pour un administrateur, boutique pour un client.
 */
class AuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Traite la tentative de connexion.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            // Comptabilise la tentative echouee (verrou pendant 60 s apres 5 echecs).
            RateLimiter::hit($request->throttleKey(), 60);

            throw ValidationException::withMessages([
                'email' => 'Ces identifiants ne correspondent a aucun compte.',
            ]);
        }

        RateLimiter::clear($request->throttleKey());

        // Protection contre la fixation de session.
        $request->session()->regenerate();

        return $this->redirectByRole()
            ->with('success', 'Bienvenue, ' . Auth::user()->name . ' !');
    }

    /**
     * Affiche le formulaire d'inscription client.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Cree un compte client puis connecte l'utilisateur.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name'     => $request->string('name')->toString(),
            'email'    => $request->string('email')->toString(),
            'password' => $request->string('password')->toString(), // hache par le cast "hashed"
            'role'     => User::ROLE_USER, // jamais admin depuis le formulaire public
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('shop.products.index')
            ->with('success', 'Votre compte a bien ete cree. Bonne visite !');
    }

    /**
     * Deconnecte l'utilisateur et invalide la session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Vous avez ete deconnecte.');
    }

    /**
     * Redirige vers l'espace correspondant au role de l'utilisateur connecte.
     */
    protected function redirectByRole(): RedirectResponse
    {
        return Auth::user()->isAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('shop.home'));
    }
}
