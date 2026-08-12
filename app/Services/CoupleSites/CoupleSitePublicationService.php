<?php

declare(strict_types=1);

namespace App\Services\CoupleSites;

use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;
use App\Models\Plan;

final class CoupleSitePublicationService
{
    public function activate(CoupleSite $site, Plan $plan): CoupleSite
    {
        $site->update([
            'plan_id' => $plan->id,
            'status' => CoupleSiteStatus::Active,
            'public_url' => CoupleSite::publicUrlFor($site->user->external_id, $site->slug),
            'published_at' => $site->published_at ?? now(),
            'expires_at' => $plan->duration_days ? now()->addDays($plan->duration_days) : null,
        ]);

        return $site->refresh();
    }
}
