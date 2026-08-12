<?php

declare(strict_types=1);

namespace App\Services\Tickets\DTO;

final readonly class CreateTicketData
{
    public function __construct(
        public string $subject,
        public string $body,
    ) {}
}
