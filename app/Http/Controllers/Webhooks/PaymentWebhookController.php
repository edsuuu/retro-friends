<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\Payments\Webhooks\PaymentWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

final class PaymentWebhookController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const array MASKED_HEADERS = ['authorization', 'x-webhook-signature', 'cookie'];

    public function __invoke(Request $request, PaymentWebhookService $service): JsonResponse
    {
        $headers = collect($request->headers->all())
            ->map(fn (array $values): string => implode(', ', $values))
            ->all();
        // Só o corpo: $request->all() junta a query string, e é lá que vem o webhookSecret —
        // que acabaria gravado no log e na coluna payload da tabela.
        /** @var array<string, mixed> $payload */
        $payload = $request->json()->all();

        // O corpo cru é registrado antes de qualquer interpretação: quando o Content-Type
        // não bate, o $request->all() volta vazio e só o cru mostra o que de fato chegou.
        Log::channel('payments')->info('[INFO] webhook recebido', [
            'ip' => $request->ip(),
            'url' => $request->url(),
            'headers' => $this->maskedHeaders($headers),
            'body' => $request->getContent(),
            'payload' => $payload,
        ]);

        try {
            $service->handle($payload, $headers);
        } catch (InvalidArgumentException $invalidArgumentException) {
            return response()->json(['message' => $invalidArgumentException->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json(['received' => true]);
    }

    /**
     * O corpo vai inteiro para o log, mas assinatura e credencial de header, não.
     *
     * @param  array<string, string>  $headers
     * @return array<string, string>
     */
    private function maskedHeaders(array $headers): array
    {
        foreach (self::MASKED_HEADERS as $key) {
            if (isset($headers[$key])) {
                $headers[$key] = '***';
            }
        }

        return $headers;
    }
}
