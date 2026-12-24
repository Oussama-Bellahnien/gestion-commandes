<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * Validation du formulaire de connexion, avec limitation du nombre
 * de tentatives (protection contre le forcage de mot de passe).
 */
class LoginRequest extends FormRequest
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
            'email'    => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'email'    => 'adresse e-mail',
            'password' => 'mot de passe',
        ];
    }

    /**
     * Cle de limitation : e-mail + adresse IP.
     */
    public function throttleKey(): string
    {
        return strtolower((string) $this->input('email')) . '|' . $this->ip();
    }

    /**
     * Bloque apres 5 tentatives echouees.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Trop de tentatives de connexion. Reessayez dans {$seconds} seconde(s).",
        ]);
    }
}
