<?php

declare(strict_types=1);

namespace App\Enums;

enum CoupleSiteStatus: string
{
    case Draft = 'draft';
    case PendingPayment = 'pending_payment';
    case Active = 'active';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Rascunho',
            self::PendingPayment => 'Pendente pagamento',
            self::Active => 'Ativo',
            self::Expired => 'Expirado',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Draft => 'neutral',
            self::PendingPayment => 'warning',
            self::Active => 'success',
            self::Expired => 'danger',
        };
    }
}
