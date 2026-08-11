<?php

declare(strict_types=1);

namespace App\Services\CoupleSites\DTO;

use App\Enums\CoupleSiteType;
use Carbon\CarbonInterface;

final readonly class UpdateCoupleSiteData
{
    /**
     * @param  array<int, string>|null  $peopleNames
     * @param  array<string, mixed>|null  $content
     */
    public function __construct(
        public ?CoupleSiteType $type = null,
        public ?string $title = null,
        public ?array $peopleNames = null,
        public ?CarbonInterface $mainDate = null,
        public ?string $message = null,
        public ?string $musicUrl = null,
        public ?string $slug = null,
        public ?array $content = null,
    ) {}
}
