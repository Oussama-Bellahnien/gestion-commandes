<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation des formulaires d'ajout et de modification d'une categorie.
 * Le meme Request sert aux deux actions (store et update).
 */
class CategoryRequest extends FormRequest
{
    /**
     * L'acces est deja restreint par le middleware "admin" sur la route.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // En modification, on ignore la categorie courante pour la regle d'unicite.
        $categoryId = $this->route('category')?->id;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('categories', 'name')->ignore($categoryId),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name'        => 'nom de la categorie',
            'description' => 'description',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'Une categorie portant ce nom existe deja.',
        ];
    }
}
