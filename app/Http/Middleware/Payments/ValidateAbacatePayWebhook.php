<?php

declare(strict_types=1);

namespace App\Http\Middleware\Payments;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final class ValidateAbacatePayWebhook
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');
        $request->headers->set('Content-Type', 'application/json');

        $secret = config('services.abacatepay.webhook_secret');

        if (! is_string($secret) || blank($secret)) {
            Log::channel('payments')->error('[ERRO] webhook recusado: ABACATEPAY_WEBHOOK_SECRET não está configurado');

            abort(401, 'Webhook secret inválido.');
        }

        $receivedSecret = $request->query('webhookSecret');

        abort_unless(
            is_string($receivedSecret) && hash_equals($secret, $receivedSecret),
            401,
            'Webhook secret inválido.'
        );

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
