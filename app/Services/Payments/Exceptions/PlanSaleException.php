<?php

declare(strict_types=1);

namespace App\Services\Payments\Exceptions;

use RuntimeException;

final class PlanSaleException extends RuntimeException
{
    public static function offSale(): self
    {
        return new self('O plano está fora de venda.');
    }

    public static function priceChanged(): self
    {
        return new self('O preço do plano mudou depois de mostrado ao comprador.');
    }
}
