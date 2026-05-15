<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentGateway: string
{
    case AbacatePay = 'abacate_pay';

    public function label(): string
    {
        return match ($this) {
            self::AbacatePay => 'Abacate Pay',
        };
    }
}
