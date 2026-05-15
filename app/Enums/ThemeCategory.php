<?php

declare(strict_types=1);

namespace App\Enums;

enum ThemeCategory: string
{
    case Couple = 'couple';
    case Friendship = 'friendship';
    case Retrospective = 'retrospective';
    case Seasonal = 'seasonal';

    public function label(): string
    {
        return match ($this) {
            self::Couple => 'Casal',
            self::Friendship => 'Amizade',
            self::Retrospective => 'Retrospectiva',
            self::Seasonal => 'Sazonal',
        };
    }
}
