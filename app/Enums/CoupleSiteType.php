<?php

declare(strict_types=1);

namespace App\Enums;

enum CoupleSiteType: string
{
    case Couple = 'couple';
    case Friendship = 'friendship';
    case Retrospective = 'retrospective';
    case Birthday = 'birthday';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Couple => 'Casal',
            self::Friendship => 'Amizade',
            self::Retrospective => 'Retrospectiva',
            self::Birthday => 'Aniversário',
            self::Other => 'Outro',
        };
    }
}
