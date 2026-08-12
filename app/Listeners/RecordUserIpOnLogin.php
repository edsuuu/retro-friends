<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Models\UserIpLog;
use App\Notifications\NewLoginDetected;
use App\Services\Security\UserIpLogger;
use Carbon\CarbonInterface;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class RecordUserIpOnLogin
{
    public function __construct(
        private UserIpLogger $logger,
        private Request $request,
    ) {}

    /**
     * O last_seen_at é lido antes do record(), que empurra o campo para agora.
     */
    public function handle(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        try {
            $lastSeenAt = $this->lastSeenAt($event->user);

            $log = $this->logger->record($event->user, $this->request);

            if ($this->shouldAlert($event->user, $log, $lastSeenAt)) {
                $event->user->notify(new NewLoginDetected($log));
            }
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao registrar o IP do login', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'user_id' => $event->user->id,
            ]);
        }
    }

    private function lastSeenAt(User $user): ?CarbonInterface
    {
        $log = UserIpLog::query()
            ->where('user_id', $user->getKey())
            ->where('ip', $this->request->ip() ?? '0.0.0.0')
            ->first();

        return is_null($log) ? null : $log->last_seen_at;
    }

    /**
     * Avisa em IP inédito e também quando um IP conhecido reaparece depois da janela de
     * silêncio — sessão de "manter conectado" retomada meses depois merece o mesmo aviso.
     * Nunca no primeiro login de todos: aí o cadastro dispararia dois e-mails seguidos.
     */
    private function shouldAlert(User $user, UserIpLog $log, ?CarbonInterface $lastSeenAt): bool
    {
        if ($user->ipLogs()->count() < 2) {
            return false;
        }

        if ($log->wasRecentlyCreated) {
            return true;
        }

        $days = config()->integer('security.new_login_alert_days');

        return ! is_null($lastSeenAt) && $lastSeenAt->diffInDays(now()) >= $days;
    }
}
