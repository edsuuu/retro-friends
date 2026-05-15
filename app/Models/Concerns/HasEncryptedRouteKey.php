<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use RuntimeException;

/**
 * Criptografa o ID do modelo nas URLs para prevenir enumeração (IDOR).
 *
 * O valor exposto na URL é um token criptografado com a APP_KEY.
 * O banco de dados continua usando o ID inteiro normalmente.
 *
 * @mixin Model
 */
trait HasEncryptedRouteKey
{
    /**
     * Retorna o ID criptografado como chave de rota (usado ao gerar URLs).
     */
    public function getRouteKey(): string
    {
        $key = $this->getKey();

        return Crypt::encryptString(is_scalar($key) ? (string) $key : '');
    }

    /**
     * Resolve o model a partir do token criptografado recebido na URL.
     *
     * @param  string  $value  token criptografado
     * @param  string|null  $field
     */
    public function resolveRouteBinding(mixed $value, $field = null): ?Model
    {
        if (blank($value)) {
            return null;
        }

        try {
            $id = Crypt::decryptString($value);
        } catch (RuntimeException) {
            return null;
        }

        return $this->where($field ?? $this->getRouteKeyName(), $id)->first();
    }
}
