@extends('layouts.auth')

@section('title', 'Connexion')
@section('visual-title', 'Bon retour parmi nous')
@section('visual-text', 'Connectez-vous pour acceder a la boutique ou a l\'espace d\'administration.')

@section('content')

    <div class="mb-4">
        <h1 class="h3 mb-1">Connexion</h1>
        <p class="text-muted mb-0" style="font-size:.9rem">
            Entrez vos identifiants pour acceder a votre espace.
        </p>
    </div>

    {{-- Erreurs de validation --}}
    <x-validation-errors />

    <form action="{{ route('login.store') }}" method="POST" data-guard>
        @csrf {{-- Protection CSRF obligatoire --}}

        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autofocus autocomplete="email"
                       placeholder="vous@exemple.ma">
            </div>
            @error('email')
                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="current-password" placeholder="••••••••">
                <button class="btn btn-ghost" type="button" id="togglePassword" aria-label="Afficher le mot de passe">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1"
                   {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember" style="font-size:.87rem">Se souvenir de moi</label>
        </div>

        <button type="submit" class="btn btn-accent w-100 py-2" data-busy-label="Connexion...">
            <i class="bi bi-box-arrow-in-right"></i> Se connecter
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-4" style="font-size:.88rem">
        Pas encore de compte ?
        <a href="{{ route('register') }}" class="fw-semibold" style="color:var(--accent-strong)">Creer un compte client</a>
    </p>

    {{-- Comptes de demonstration crees par les seeders --}}
    <div class="demo-box">
        <div class="fw-bold mb-2" style="font-size:.78rem;letter-spacing:.06em;text-transform:uppercase;color:var(--ink-500)">
            <i class="bi bi-info-circle"></i> Comptes de demonstration
        </div>

        <div class="demo-box__row">
            <span><strong>Admin</strong> <code>admin@shopmanager.ma</code> / <code>admin1234</code></span>
            <button type="button" class="demo-fill" data-demo-fill
                    data-demo-email="admin@shopmanager.ma" data-demo-password="admin1234">Remplir</button>
        </div>

        <div class="demo-box__row">
            <span><strong>Client</strong> <code>client@shopmanager.ma</code> / <code>client1234</code></span>
            <button type="button" class="demo-fill" data-demo-fill
                    data-demo-email="client@shopmanager.ma" data-demo-password="client1234">Remplir</button>
        </div>
    </div>

    <p class="text-center mt-4 mb-0">
        <a href="{{ route('shop.home') }}" class="text-muted" style="font-size:.85rem">
            <i class="bi bi-arrow-left"></i> Retour a la boutique
        </a>
    </p>

    <script>
        // Affichage / masquage du mot de passe.
        document.getElementById('togglePassword').addEventListener('click', function () {
            var input = document.getElementById('password');
            var icon = this.querySelector('i');
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            icon.className = hidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
@endsection
