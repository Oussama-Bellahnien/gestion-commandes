<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation du formulaire de passage de commande (espace client).
 *
 * Seules les informations de livraison sont acceptees depuis le formulaire :
 * les produits, les quantites et les prix proviennent du panier en session
 * et sont revalides cote serveur contre la base de donnees.
 */
class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:3', 'max:255'],
            'address'       => ['required', 'string', 'min:10', 'max:500'],
            'phone'         => ['nullable', 'string', 'max:30', 'regex:/^[0-9 +().-]{6,30}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'customer_name' => 'nom du client',
            'address'       => 'adresse de livraison',
            'phone'         => 'telephone',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'address.min'   => "L'adresse de livraison doit etre suffisamment detaillee (10 caracteres minimum).",
            'phone.regex'   => 'Le numero de telephone saisi est invalide.',
        ];
    }
}
