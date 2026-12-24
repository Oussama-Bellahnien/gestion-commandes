{{--
    Notifications de succes et d'erreur.
    Alimentees par les redirections : ->with('success', '...') ou ->with('error', '...').
--}}
@php
    $messages = [
        'success' => ['icon' => 'bi-check-circle-fill', 'title' => 'Operation reussie'],
        'error'   => ['icon' => 'bi-exclamation-octagon-fill', 'title' => 'Une erreur est survenue'],
        'warning' => ['icon' => 'bi-exclamation-triangle-fill', 'title' => 'Attention'],
        'info'    => ['icon' => 'bi-info-circle-fill', 'title' => 'Information'],
    ];
@endphp

<div class="flash-stack" aria-live="polite" aria-atomic="true">
    @foreach ($messages as $type => $meta)
        @if (session()->has($type))
            <div class="flash flash--{{ $type }}" role="alert">
                <i class="bi {{ $meta['icon'] }} flash__icon"></i>
                <div class="flash__body">
                    <span class="flash__title">{{ $meta['title'] }}</span>
                    {{ session($type) }}
                </div>
                <button type="button" class="flash__close" aria-label="Fermer">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif
    @endforeach
</div>
