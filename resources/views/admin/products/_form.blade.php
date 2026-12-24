{{--
    Formulaire partage par les pages d'ajout et de modification d'un produit.
    Variables attendues : $product, $categories, $action, $method, $submitLabel.
    enctype="multipart/form-data" est indispensable pour le televersement de l'image.
--}}
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" data-guard>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">

        {{-- ---------- Colonne principale ---------- --}}
        <div class="col-lg-7">
            <div class="ui-card">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-box-seam"></i> Informations generales</h2>
                </div>

                <div class="ui-card__body">

                    <div class="mb-3">
                        <label for="name" class="form-label">Nom du produit <span class="req">*</span></label>
                        <input type="text" id="name" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}" required autofocus
                               placeholder="Exemple : Ordinateur portable 14 pouces">
                        @error('name')
                            <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categorie <span class="req">*</span></label>
                        <select id="category_id" name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">— Choisir une categorie —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                        @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror

                        @if ($categories->isEmpty())
                            <div class="form-text text-danger">
                                Aucune categorie n'existe encore.
                                <a href="{{ route('admin.categories.create') }}">Creez-en une d'abord</a>.
                            </div>
                        @endif
                    </div>

                    <div class="mb-0">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Caracteristiques, dimensions, garantie...">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                        <div class="form-text">2000 caracteres maximum.</div>
                    </div>
                </div>
            </div>

            <div class="ui-card mt-3">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-cash-coin"></i> Prix et stock</h2>
                </div>

                <div class="ui-card__body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="price" class="form-label">Prix unitaire <span class="req">*</span></label>
                            <div class="input-group">
                                <input type="number" id="price" name="price" step="0.01" min="0"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', $product->price) }}" required placeholder="0.00">
                                <span class="input-group-text">DH</span>
                            </div>
                            @error('price')
                                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="quantity" class="form-label">Quantite en stock <span class="req">*</span></label>
                            <div class="input-group">
                                <input type="number" id="quantity" name="quantity" step="1" min="0"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       value="{{ old('quantity', $product->quantity) }}" required placeholder="0">
                                <span class="input-group-text">unite(s)</span>
                            </div>
                            @error('quantity')
                                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                            <div class="form-text">Le stock est decremente automatiquement a chaque commande.</div>
                        </div>
                    </div>

                    <hr class="my-3" style="border-color:var(--ink-200)">

                    <div class="form-check form-switch">
                        {{-- Champ cache : garantit l'envoi de la valeur 0 quand la case est decochee --}}
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                               role="switch" @checked(old('is_active', $product->is_active ?? true))>
                        <label class="form-check-label" for="is_active">
                            <strong>Produit actif</strong>
                            <span class="d-block form-text mt-0">Visible et commandable dans la boutique.</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- ---------- Colonne image ---------- --}}
        <div class="col-lg-5">
            <div class="ui-card">
                <div class="ui-card__header">
                    <h2 class="ui-card__title"><i class="bi bi-image"></i> Image du produit</h2>
                </div>

                <div class="ui-card__body">

                    {{-- Apercu de l'image existante --}}
                    @if ($product->image)
                        <div class="mb-3 text-center">
                            <p class="form-label d-block text-start">Image actuelle</p>
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                 class="image-preview w-100">
                        </div>
                    @endif

                    {{-- Zone de depot --}}
                    <div class="image-drop @error('image') border-danger @enderror"
                         data-image-upload="#imagePreview">
                        <i class="bi bi-cloud-arrow-up d-block mb-2"></i>
                        <p class="mb-1 fw-semibold" style="font-size:.9rem;color:var(--ink-700)">
                            Glissez une image ici ou cliquez pour parcourir
                        </p>
                        <p class="mb-2" style="font-size:.79rem;color:var(--ink-500)">
                            JPG, PNG, WEBP ou GIF &middot; 2 Mo maximum
                        </p>
                        <p class="mb-0 fw-semibold" style="font-size:.8rem;color:var(--accent-strong)" data-image-name></p>

                        <input type="file" name="image" id="image" accept="image/*"
                               class="d-none @error('image') is-invalid @enderror">
                    </div>

                    @error('image')
                        <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror

                    {{-- Apercu du nouveau fichier choisi --}}
                    <div class="text-center mt-3">
                        <img id="imagePreview" src="" alt="Apercu de la nouvelle image"
                             class="image-preview w-100 d-none">
                    </div>

                    @if ($product->exists)
                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle"></i>
                            Laissez ce champ vide pour conserver l'image actuelle.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Boutons d'action --}}
            <div class="ui-card mt-3">
                <div class="ui-card__body d-flex gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost flex-grow-1">
                        <i class="bi bi-arrow-left"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-accent flex-grow-1" data-busy-label="Enregistrement...">
                        <i class="bi bi-check-lg"></i> {{ $submitLabel }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
