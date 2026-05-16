<?php

declare(strict_types=1);

namespace App\Http\Middleware\Payments;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ValidateAbacatePayWebhook
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');
        $request->headers->set('Content-Type', 'application/json');

        $this->validateSecret($request);
        $this->validateSignature($request);

        /** @var Response */
        return $next($request);
    }

    private function validateSecret(Request $request): void
    {
        $secret = config('services.abacatepay.webhook_secret');

        if (! is_string($secret) || blank($secret)) {
            return;
        }

        abort_if($request->query('webhookSecret') !== $secret, 401, 'Webhook secret inválido.');
    }

    private function validateSignature(Request $request): void
    {
        $publicKey = config('services.abacatepay.webhook_public_key');
        $signature = $request->header('X-Webhook-Signature');

        if (! is_string($publicKey) || blank($publicKey)
            || ! is_string($signature) || blank($signature)) {
            return;
        }

        $expected = base64_encode(
            hash_hmac('sha256', $request->getContent(), $publicKey, true)
        );

        abort_unless(hash_equals($expected, $signature), 401, 'Assinatura do webhook inválida.');
    }
}
