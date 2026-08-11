<?php

declare(strict_types=1);

namespace App\Services\CoupleSites;

use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;

final class CoupleSiteExpirationService
{
    public function expire(CoupleSite $site): CoupleSite
    {
        $site->update(['status' => CoupleSiteStatus::Expired]);

        return $site->refresh();
    }

    public function expireIfPastDue(CoupleSite $site): CoupleSite
    {
        if (! is_null($site->expires_at) && $site->expires_at->isPast()) {
            return $this->expire($site);
        }

        return $site;
    }
}
