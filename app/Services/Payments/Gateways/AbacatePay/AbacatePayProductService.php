<?php

declare(strict_types=1);

namespace App\Services\Payments\Gateways\AbacatePay;

use App\Models\Plan;
use App\Services\Payments\Gateways\AbacatePay\Exceptions\AbacatePayException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

final class AbacatePayProductService
{
    /**
     * Sincroniza um plano com a AbacatePay.
     *
     * A API não tem endpoint de UPDATE, então quando o plano já tem um
     * product_id, deletamos o antigo e criamos um novo.
     *
     * Outro administrador pode gravar durante a chamada, por isso o estado é gravado com a condição no próprio
     * UPDATE: o produto só vale para o nome e o preço enviados, e uma falha não derruba o que já foi aceito.
     *
     * @throws Throwable
     */
    public function sync(Plan $plan): void
    {
        try {
            $plan->refresh();
            $previousId = $plan->external_product_id;

            $newId = $this->createOnGateway($plan);

            $updated = Plan::query()
                ->whereKey($plan->id)
                ->where('name', $plan->name)
                ->where('price_cents', $plan->price_cents)
                ->update([
                    'external_product_id' => $newId,
                    'sync_status' => Plan::SYNC_STATUS_SYNCED,
                    'sync_error' => null,
                ]);

            if ($updated === 0) {
                throw AbacatePayException::outdatedPlan();
            }

            if (! is_null($previousId) && $previousId !== $newId) {
                $this->safeDelete($previousId);
            }
        } catch (Throwable $throwable) {
            Plan::query()
                ->whereKey($plan->id)
                ->where('sync_status', '!=', Plan::SYNC_STATUS_SYNCED)
                ->update([
                    'sync_status' => Plan::SYNC_STATUS_FAILED,
                    'sync_error' => $throwable->getMessage(),
                ]);

            throw $throwable;
        }
    }

    public function delete(Plan $plan): void
    {
        if (is_null($plan->external_product_id)) {
            return;
        }

        $this->safeDelete($plan->external_product_id);
    }

    private function createOnGateway(Plan $plan): string
    {
        $payload = [
            'externalId' => 'plan_'.$plan->id.'_'.now()->format('YmdHis').'_'.bin2hex(random_bytes(3)),
            'name' => $plan->name,
            'price' => $plan->price_cents,
            'currency' => 'BRL',
            'description' => $plan->name.' — Retro Friends',
        ];

        $response = $this->client()->post('/products/create', $payload);

        if ($response->failed()) {
            /** @var array<string, mixed>|null $body */
            $body = $response->json();
            $body = is_array($body) ? $body : null;
            $error = data_get($body, 'error');
            $errorMessage = is_scalar($error) && filled((string) $error) ? (string) $error : null;

            throw AbacatePayException::fromApiError(
                $errorMessage,
                'Não foi possível criar o produto na AbacatePay.'
            );
        }

        /** @var array<string, mixed> $body */
        $body = $response->json();
        $id = data_get($body, 'data.id', data_get($body, 'id'));

        if (! is_string($id) || $id === '') {
            throw AbacatePayException::invalidResponse('produto sem "id" na resposta.');
        }

        return $id;
    }

    private function safeDelete(string $productId): void
    {
        try {
            $this->client()
                ->withQueryParameters(['id' => $productId])
                ->withBody('{}')
                ->post('/products/delete')
                ->throw();
        } catch (Throwable $throwable) {
            Log::channel('daily')->warning('[WARN] falha ao remover o produto antigo na AbacatePay', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'product_id' => $productId,
            ]);
        }
    }

    private function client(): PendingRequest
    {
        /** @var string $baseUrl */
        $baseUrl = config('services.abacatepay.base_url');
        /** @var string|null $token */
        $token = config('services.abacatepay.token');

        if (! is_string($token) || blank($token)) {
            throw AbacatePayException::missingConfig('ABACATEPAY_API_KEY');
        }

        return Http::baseUrl($baseUrl)
            ->acceptJson()
            ->asJson()
            ->withToken($token);
    }
}
