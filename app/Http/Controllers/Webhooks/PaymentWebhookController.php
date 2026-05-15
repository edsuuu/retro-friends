<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\Payments\Webhooks\PaymentWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

final class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentWebhookService $service): JsonResponse
    {
        $headers = collect($request->headers->all())
            ->map(fn (array $values): string => implode(', ', $values))
            ->all();
        /** @var array<string, mixed> $payload */
        $payload = $request->all();

        try {
            $service->handle($request, $payload, $headers);
        } catch (InvalidArgumentException $invalidArgumentException) {
            return response()->json(['message' => $invalidArgumentException->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json(['received' => true]);
    }
}
