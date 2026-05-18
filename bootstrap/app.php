<?php

declare(strict_types=1);

use App\Http\Middleware\Payments\ValidateAbacatePayWebhook;
use App\Http\Middleware\Security\BlockUnauthorizedAccess;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'webhooks/abacatepay',
        ]);

        $middleware->appendToGroup('web', BlockUnauthorizedAccess::class);

        $middleware->alias([
            'webhook.abacatepay' => ValidateAbacatePayWebhook::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (Throwable $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                $status = (method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500);
                if (! is_int($status)) {
                    $status = 500;
                }

                $response = [
                    'success' => false,
                    'message' => $e->getMessage() ?: 'Internal Server Error',
                ];

                if (config('app.debug')) {
                    $response['exception'] = get_class($e);
                    $response['trace'] = $e->getTrace();
                }

                return response()->json($response, $status);
            }
        });
    })->create();
