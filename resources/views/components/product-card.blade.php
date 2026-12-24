{{--
    Carte produit de la boutique.
    Le bouton "Ajouter au panier" soumet un vrai formulaire protege par CSRF.
--}}
@props(['product'])

@php
    $out = $product->quantity <= 0;
@endphp

<article class="p-card {{ $out ? 'is-out' : '' }}">

    <a href="{{ route('shop.products.show', $product) }}" class="p-card__media"
       aria-label="Voir {{ $product->name }}">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="p-card__img" loading="lazy">

        <div class="p-card__flags">
            @if ($out)
                <span class="chip chip--danger"><i class="bi bi-x-circle"></i> Rupture de stock</span>
            @elseif ($product->quantity <= 5)
                <span class="chip chip--warning"><i class="bi bi-exclamation-triangle"></i> Plus que {{ $product->quantity }}</span>
            @endif
        </div>
    </a>

    <div class="p-card__body">
        <span class="p-card__cat">{{ $product->category?->name ?? 'Sans categorie' }}</span>

        <h3 class="p-card__name">
            <a href="{{ route('shop.products.show', $product) }}">{{ $product->name }}</a>
        </h3>

        <div class="d-flex align-items-center justify-content-between gap-2">
            <span class="p-card__price">@money($product->price)</span>
            <span class="chip chip--{{ $product->stock_class }}">
                <span class="dot"></span> {{ $out ? 'Epuise' : $product->quantity . ' en stock' }}
            </span>
        </div>

        <div class="p-card__foot">
            @if ($out)
                <button class="btn btn-ghost btn-sm w-100" disabled>
                    <i class="bi bi-slash-circle"></i> Indisponible
                </button>
            @elseif (auth()->check())
                <form action="{{ route('shop.cart.add', $product) }}" method="POST" class="flex-grow-1" data-guard>
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-accent btn-sm w-100" data-busy-label="Ajout...">
                        <i class="bi bi-cart-plus"></i> Ajouter au panier
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-accent btn-sm w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Se connecter pour commander
                </a>
            @endif

            <a href="{{ route('shop.products.show', $product) }}" class="btn-icon btn-icon--accent flex-shrink-0"
               data-bs-toggle="tooltip" title="Voir le detail">
                <i class="bi bi-eye"></i>
            </a>
        </div>
    </div>
</article>
