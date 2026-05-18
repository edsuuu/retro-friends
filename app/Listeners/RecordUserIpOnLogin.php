<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Services\Security\UserIpLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use Throwable;

final readonly class RecordUserIpOnLogin
{
    public function __construct(
        private UserIpLogger $logger,
        private Request $request,
    ) {}

    public function handle(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        try {
            $this->logger->record($event->user, $this->request);
        } catch (Throwable $throwable) {
            report($throwable);
        }
    }
}
