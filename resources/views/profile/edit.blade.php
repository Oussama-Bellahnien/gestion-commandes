{{--
    Page « Mon profil ».

    Elle sert aux deux espaces : le layout est choisi selon le role, afin que
    l'administrateur reste dans sa barre laterale et le client dans la
    boutique. Variable attendue : $user (l'utilisateur connecte).
--}}
@extends($user->isAdmin() ? 'layouts.admin' : 'layouts.shop')

@section('title', 'Mon profil')
@section('heading', 'Mon profil')
@section('subheading', 'Photo, identite et mot de passe')

@section('content')

    @unless ($user->isAdmin())
        <div class="page-head">
            <div>
                <div class="crumbs">
                    <a href="{{ route('shop.home') }}">Accueil</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>Mon profil</span>
                </div>
                <h1>Mon profil</h1>
                <p>Photo, identite et mot de passe</p>
            </div>

            <a href="{{ route('shop.orders.index') }}" class="btn btn-ghost">
                <i class="bi bi-bag"></i> Mes commandes
            </a>
        </div>
    @endunless

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" data-guard>
        @csrf
        @method('PUT')

        <div class="row g-3">

            {{-- ---------- Photo de profil ---------- --}}
            <div class="col-lg-5">
                <div class="ui-card">
                    <div class="ui-card__header">
                        <h2 class="ui-card__title"><i class="bi bi-person-badge"></i> Photo de profil</h2>
                    </div>

                    <div class="ui-card__body">

                        <div class="avatar-field mb-3">
                            {{-- #avatarPreview est mis a jour en direct par public/js/app.js --}}
                            <img src="{{ $user->avatar_url }}" alt=""
                                 class="avatar avatar--img avatar--xl" id="avatarPreview">

                            <div>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <div class="text-muted" style="font-size:.82rem">{{ $user->email }}</div>
                                <div class="text-muted mt-1" style="font-size:.78rem">
                                    @if ($user->hasCustomAvatar())
                                        <i class="bi bi-image"></i> Photo personnalisee
                                    @else
                                        <i class="bi bi-palette"></i> Avatar genere a partir de vos initiales
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Zone de depot, identique a celle des produits --}}
                        <div class="image-drop @error('avatar') border-danger @enderror"
                             data-image-upload="#avatarPreview">
                            <i class="bi bi-cloud-arrow-up d-block mb-2"></i>
                            <p class="mb-1 fw-semibold" style="font-size:.9rem;color:var(--ink-700)">
                                Glissez une photo ici ou cliquez pour parcourir
                            </p>
                            <p class="mb-2" style="font-size:.79rem;color:var(--ink-500)">
                                JPG, PNG ou WEBP &middot; 64 x 64 pixels minimum &middot; 2 Mo maximum
                            </p>
                            <p class="mb-0 fw-semibold" style="font-size:.8rem;color:var(--accent-strong)" data-image-name></p>

                            <input type="file" name="avatar" id="avatar"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="d-none @error('avatar') is-invalid @enderror">
                        </div>

                        @error('avatar')
                            <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror

                        <p class="text-muted mb-0 mt-2" style="font-size:.78rem">
                            Sans photo televersee, un avatar colore est genere a partir de vos
                            initiales et de votre adresse e-mail.
                        </p>
                    </div>
                </div>
            </div>

            {{-- ---------- Identite et mot de passe ---------- --}}
            <div class="col-lg-7">
                <div class="ui-card">
                    <div class="ui-card__header">
                        <h2 class="ui-card__title"><i class="bi bi-person"></i> Informations personnelles</h2>
                    </div>

                    <div class="ui-card__body">

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet <span class="req">*</span></label>
                            <input type="text" id="name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required maxlength="120">
                            @error('name')
                                <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label for="email" class="form-label">Adresse e-mail <span class="req">*</span></label>
                            <input type="email" id="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required maxlength="191">
                            @error('email')
                                <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                            <div class="form-text">Elle vous sert a vous connecter.</div>
                        </div>
                    </div>
                </div>

                <div class="ui-card mt-3">
                    <div class="ui-card__header">
                        <h2 class="ui-card__title"><i class="bi bi-shield-lock"></i> Mot de passe</h2>
                    </div>

                    <div class="ui-card__body">
                        <p class="text-muted" style="font-size:.84rem">
                            Laissez ces deux champs vides pour conserver votre mot de passe actuel.
                        </p>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       autocomplete="new-password" minlength="8">
                                @error('password')
                                    <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="password_confirmation" class="form-label">Confirmation</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" autocomplete="new-password" minlength="8">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2"></i> Enregistrer les modifications
                    </button>

                    <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('shop.home') }}"
                       class="btn btn-ghost">
                        <i class="bi bi-x-lg"></i> Annuler
                    </a>
                </div>
            </div>
        </div>
    </form>

    {{--
        Suppression de la photo : formulaire distinct, place en dehors du
        formulaire principal (un formulaire ne peut pas en contenir un autre).
        Le bouton porte data-confirm, la modale partagee s'occupe du reste.
    --}}
    @if ($user->hasCustomAvatar())
        <div class="row g-3 mt-0">
            <div class="col-lg-5">
                <form action="{{ route('profile.avatar.destroy') }}" method="POST" class="ui-card">
                    @csrf
                    @method('DELETE')

                    <div class="ui-card__body d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <div class="fw-semibold" style="font-size:.9rem">Supprimer la photo</div>
                            <div class="text-muted" style="font-size:.8rem">
                                L'avatar aux initiales reprendra sa place.
                            </div>
                        </div>

                        <button type="button" class="btn btn-outline-danger btn-sm"
                                data-confirm="Votre photo de profil sera definitivement supprimee."
                                data-confirm-title="Supprimer la photo ?">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

@endsection
