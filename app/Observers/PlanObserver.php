<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Plan;
use App\Services\Payments\Gateways\AbacatePay\AbacatePayProductService;
use Throwable;

final readonly class PlanObserver
{
    public function __construct(private AbacatePayProductService $productService) {}

    public function saved(Plan $plan): void
    {
        $needsSync = $plan->wasChanged(['name', 'price_cents'])
            || $plan->external_product_id === null
            || $plan->sync_status !== Plan::SYNC_STATUS_SYNCED;

        if (! $needsSync) {
            return;
        }

        try {
            $this->productService->sync($plan);
        } catch (Throwable $throwable) {
            report($throwable);
        }
    }

    public function deleting(Plan $plan): void
    {
        try {
            $this->productService->delete($plan);
        } catch (Throwable $throwable) {
            report($throwable);
        }
    }
}
