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

        $secret = config('services.abacatepay.webhook_secret');

        if (is_string($secret) && filled($secret)) {
            abort_if($request->query('webhookSecret') !== $secret, 401, 'Webhook secret inválido.');
        }

        $publicKey = config('services.abacatepay.webhook_public_key');

        if (is_string($publicKey) && filled($publicKey)) {
            $expected = base64_encode(
                hash_hmac('sha256', $request->getContent(), $publicKey, true)
            );

            abort_unless(
                hash_equals($expected, (string) $request->header('X-Webhook-Signature')),
                401,
                'Assinatura do webhook inválida.'
            );
        }

        /** @var Response */
        return $next($request);
    }
}
