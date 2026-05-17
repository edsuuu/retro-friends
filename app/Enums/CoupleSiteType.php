<?php

declare(strict_types=1);

namespace App\Enums;

enum CoupleSiteType: string
{
    case Couple = 'couple';
    case Friendship = 'friendship';
    case Retrospective = 'retrospective';
    case Birthday = 'birthday';

    public function label(): string
    {
        return match ($this) {
            self::Couple => 'Casal',
            self::Friendship => 'Amizade',
            self::Retrospective => 'Retrospectiva',
            self::Birthday => 'Aniversário',
        };
    }

    public function publicTemplate(): string
    {
        return 'components.public.templates.'.$this->value;
    }
}
