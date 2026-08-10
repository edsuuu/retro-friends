<?php

declare(strict_types=1);

namespace App\Services\CoupleSites\DTOs;

use App\Enums\CoupleSiteType;
use Carbon\CarbonInterface;

final readonly class CreateCoupleSiteData
{
    /**
     * @param  array<int, string>  $peopleNames
     */
    public function __construct(
        public CoupleSiteType $type,
        public string $title,
        public array $peopleNames = [],
        public ?CarbonInterface $mainDate = null,
        public ?string $message = null,
        public ?string $musicUrl = null,
        public ?string $slug = null,
    ) {}
}
