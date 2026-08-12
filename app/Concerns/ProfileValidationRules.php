<?php

declare(strict_types=1);

namespace App\Concerns;

use App\Models\User;
use Illuminate\Validation\Rule;

trait ProfileValidationRules
{
    /**
     * Nome e sobrenome: duas palavras ou mais, só letras (com acento), hífen e apóstrofo.
     */
    public const string FULL_NAME_REGEX = 'regex:/^\p{L}[\p{L}\x27-]+(\s+\p{L}[\p{L}\x27-]+)+$/u';

    /**
     * Get the validation rules used to validate user profiles.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function profileRules(?int $userId = null): array
    {
        return [
            'name' => $this->nameRules(),
            'email' => $this->emailRules($userId),
        ];
    }

    /**
     * Get the validation rules used to validate user names.
     *
     * @return array<int, mixed>
     */
    protected function nameRules(): array
    {
        return ['required', 'string', 'max:255', self::FULL_NAME_REGEX];
    }

    /**
     * Get the validation rules used to validate user emails.
     *
     * @return array<int, mixed>
     */
    protected function emailRules(?int $userId = null): array
    {
        return [
            'required',
            'string',
            'email:rfc'.(app()->runningUnitTests() ? '' : ',dns'),
            'max:255',
            is_null($userId)
                ? Rule::unique(User::class)
                : Rule::unique(User::class)->ignore($userId),
        ];
    }
}
