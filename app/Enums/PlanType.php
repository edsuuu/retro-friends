<?php

declare(strict_types=1);

namespace App\Enums;

enum PlanType: string
{
    case Essential = 'essential';
    case Premium = 'premium';
    case Legacy = 'legacy';

    public function label(): string
    {
        return match ($this) {
            self::Essential => 'Essencial',
            self::Premium => 'Premium',
            self::Legacy => 'Legado',
        };
    }
}
