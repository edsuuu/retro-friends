<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Plan;
use App\Services\Payments\Gateways\AbacatePay\AbacatePayProductService;
use Throwable;

final readonly class PlanObserver
{
    public function __construct(private AbacatePayProductService $productService) {}

    /**
     * Plano que já tem id de produto é intocável: o sync() apaga o produto anterior no
     * gateway antes de criar outro, e um id informado à mão aponta para um produto real
     * que ninguém aqui cadastrou. Só plano sem id ganha produto novo.
     */
    public function saved(Plan $plan): void
    {
        if (! is_null($plan->external_product_id)) {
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
