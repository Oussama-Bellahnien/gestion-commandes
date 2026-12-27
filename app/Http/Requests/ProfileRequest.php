<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation du formulaire « Mon profil ».
 *
 * Le role n'est jamais accepte depuis le formulaire : un client ne peut pas
 * se promouvoir administrateur. Le mot de passe est facultatif ; il n'est
 * modifie que si l'utilisateur en saisit un nouveau.
 */
class ProfileRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:3', 'max:120'],

            'email' => [
                'required',
                'string',
                'email',
                'max:191',
                // L'unicite ignore la ligne de l'utilisateur connecte.
                Rule::unique('users', 'email')->ignore($this->user()->id),
            ],

            'password' => ['nullable', 'string', 'min:8', 'max:72', 'confirmed'],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:2048', // 2 Mo
                'dimensions:min_width=64,min_height=64',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name'     => 'nom complet',
            'email'    => 'adresse e-mail',
            'password' => 'nouveau mot de passe',
            'avatar'   => 'photo de profil',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'avatar.dimensions' => 'La photo de profil doit mesurer au moins 64 x 64 pixels.',
            'avatar.max'        => 'La photo de profil ne doit pas depasser 2 Mo.',
            'avatar.mimes'      => 'La photo de profil doit etre au format JPG, PNG ou WEBP.',
        ];
    }
}
