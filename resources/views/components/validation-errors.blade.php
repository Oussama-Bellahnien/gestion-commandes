{{-- Recapitulatif des erreurs de validation renvoyees par le serveur. --}}
@if ($errors->any())
    <div class="validation-box mb-4 fade-up" role="alert">
        <div class="d-flex align-items-center gap-2 fw-bold">
            <i class="bi bi-exclamation-triangle-fill"></i>
            {{ $errors->count() }} erreur(s) a corriger avant de continuer :
        </div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
