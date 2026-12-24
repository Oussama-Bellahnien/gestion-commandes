{{--
    Formulaire partage par les pages d'ajout et de modification d'une categorie.
    Variables attendues : $category (modele, vide a la creation), $action, $method.
--}}
<form action="{{ $action }}" method="POST" data-guard>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="ui-card">
        <div class="ui-card__header">
            <h2 class="ui-card__title">
                <i class="bi bi-tag"></i> Informations de la categorie
            </h2>
        </div>

        <div class="ui-card__body">

            <div class="mb-3">
                <label for="name" class="form-label">Nom de la categorie <span class="req">*</span></label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $category->name) }}" required autofocus
                       placeholder="Exemple : Informatique">
                @error('name')
                    <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
                <div class="form-text">
                    Le lien (slug) est genere automatiquement a partir du nom.
                </div>
            </div>

            <div class="mb-0">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Decrivez brievement cette famille de produits (facultatif)">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
                <div class="form-text">1000 caracteres maximum.</div>
            </div>
        </div>

        <div class="ui-card__header" style="border-bottom:0;border-top:1px solid var(--ink-200)">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">
                <i class="bi bi-arrow-left"></i> Annuler
            </a>

            <button type="submit" class="btn btn-accent" data-busy-label="Enregistrement...">
                <i class="bi bi-check-lg"></i> {{ $submitLabel }}
            </button>
        </div>
    </div>
</form>
