<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Validation du formulaire d'inscription d'un client.
 *
 * Le role n'est jamais accepte depuis le formulaire : tout compte cree
 * publiquement recoit obligatoirement le role "user".
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'min:3', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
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
            'password' => 'mot de passe',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique'        => 'Cette adresse e-mail est deja utilisee.',
            'password.confirmed'  => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}
