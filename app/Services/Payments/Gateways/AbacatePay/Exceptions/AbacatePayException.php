<?php

declare(strict_types=1);

namespace App\Services\Payments\Gateways\AbacatePay\Exceptions;

use RuntimeException;

final class AbacatePayException extends RuntimeException
{
    /**
     * Cria uma exception a partir de uma mensagem de erro da API.
     */
    public static function fromApiError(?string $message, string $fallback): self
    {
        return new self(filled($message) ? $message : $fallback);
    }

    /**
     * Cria uma exception para respostas inválidas ou inesperadas.
     */
    public static function invalidResponse(string $context): self
    {
        return new self('AbacatePay retornou uma resposta inválida: '.$context);
    }

    /**
     * Cria uma exception para configurações ausentes ou inválidas.
     */
    public static function missingConfig(string $key): self
    {
        return new self('Configuração ausente para AbacatePay: '.$key);
    }

    /**
     * Cria uma exception para o plano que mudou enquanto era sincronizado.
     */
    public static function outdatedPlan(): self
    {
        return new self('O nome ou o preço mudou durante a sincronização. Sincronize de novo.');
    }
}
