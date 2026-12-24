@extends('layouts.auth')

@section('title', 'Creer un compte')
@section('visual-title', 'Rejoignez la boutique')
@section('visual-text', 'Creez votre compte client pour commander vos produits et suivre vos commandes.')

@section('content')

    <div class="mb-4">
        <h1 class="h3 mb-1">Creer un compte</h1>
        <p class="text-muted mb-0" style="font-size:.9rem">
            Quelques secondes suffisent pour commencer a commander.
        </p>
    </div>

    <x-validation-errors />

    <form action="{{ route('register.store') }}" method="POST" data-guard>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nom complet <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required autofocus placeholder="Prenom et nom">
            </div>
            @error('name')
                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autocomplete="email" placeholder="vous@exemple.ma">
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
                       required autocomplete="new-password" placeholder="••••••••">
            </div>
            <div class="form-text">8 caracteres minimum, avec au moins une lettre et un chiffre.</div>
            @error('password')
                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirmer le mot de passe <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" required autocomplete="new-password" placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="btn btn-accent w-100 py-2" data-busy-label="Creation...">
            <i class="bi bi-person-plus"></i> Creer mon compte
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-0" style="font-size:.88rem">
        Deja inscrit ?
        <a href="{{ route('login') }}" class="fw-semibold" style="color:var(--accent-strong)">Se connecter</a>
    </p>

    <p class="text-center mt-3 mb-0">
        <a href="{{ route('shop.home') }}" class="text-muted" style="font-size:.85rem">
            <i class="bi bi-arrow-left"></i> Retour a la boutique
        </a>
    </p>
@endsection
