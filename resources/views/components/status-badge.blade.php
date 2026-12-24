{{--
    Pastille de statut d'une commande (En attente / Validee / Annulee).
    Les couleurs et icones proviennent des accesseurs du modele Order.
--}}
@props(['order'])

<span class="chip chip--{{ $order->status_color }}">
    <i class="bi {{ $order->status_icon }}"></i>
    {{ $order->status_label }}
</span>
