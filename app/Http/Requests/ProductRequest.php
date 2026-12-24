<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation des formulaires d'ajout et de modification d'un produit.
 *
 * L'image est obligatoire a la creation et facultative a la modification
 * (si aucun fichier n'est envoye, l'image existante est conservee).
 */
class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * Normalise la case a cocher "produit actif" avant validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isCreate = $this->isMethod('POST');

        return [
            'name'        => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'quantity'    => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active'   => ['required', 'boolean'],
            'image'       => [
                $isCreate ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'max:2048', // 2 Mo
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name'        => 'nom du produit',
            'category_id' => 'categorie',
            'description' => 'description',
            'price'       => 'prix',
            'quantity'    => 'quantite en stock',
            'image'       => 'image',
            'is_active'   => 'statut',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.exists' => 'La categorie selectionnee est introuvable.',
            'image.max'          => "L'image ne doit pas depasser 2 Mo.",
            'image.mimes'        => 'Formats acceptes : jpg, jpeg, png, webp, gif.',
        ];
    }
}
