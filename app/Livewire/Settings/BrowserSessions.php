<?php

declare(strict_types=1);

namespace App\Livewire\Settings;

use App\Models\User;
use Carbon\CarbonImmutable;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Jenssegers\Agent\Agent;
use Livewire\Attributes\Computed;
use Livewire\Component;
use stdClass;

/**
 * @property-read array<int, array{
 *     id: string,
 *     is_current_device: bool,
 *     ip_address: string,
 *     browser: string,
 *     platform: string,
 *     device: string,
 *     device_icon: string,
 *     last_active: string,
 *     last_active_at: string
 * }> $browserSessions
 * @property-read bool $hasOwnPassword
 * @property-read bool $hasOtherBrowserSessions
 */
final class BrowserSessions extends Component
{
    public string $password = '';

    #[Computed]
    public function hasOwnPassword(): bool
    {
        /** @var User $user */
        $user = Auth::user();

        return (bool) $user->password_set_manually;
    }

    #[Computed]
    public function hasOtherBrowserSessions(): bool
    {
        return count($this->browserSessions) > 1;
    }

    /**
     * @return array<int, array{
     *     id: string,
     *     is_current_device: bool,
     *     ip_address: string,
     *     browser: string,
     *     platform: string,
     *     device: string,
     *     device_icon: string,
     *     last_active: string,
     *     last_active_at: string
     * }>
     */
    #[Computed]
    public function browserSessions(): array
    {
        if (! $this->canUseDatabaseSessions()) {
            return [];
        }

        $currentSessionId = session()->getId();

        return DB::table($this->sessionTable())
            ->where('user_id', Auth::id())
            ->orderByDesc('last_activity')
            ->get(['id', 'ip_address', 'user_agent', 'last_activity'])
            ->map(fn (stdClass $session): array => $this->formatSession($session, $currentSessionId))
            ->values()
            ->all();
    }

    public function logoutOtherBrowserSessions(): void
    {
        if ($this->hasOwnPassword) {
            $this->validate([
                'password' => ['required', 'string', 'current_password'],
            ]);
        }

        if ($this->canUseDatabaseSessions()) {
            DB::table($this->sessionTable())
                ->where('user_id', Auth::id())
                ->where('id', '!=', session()->getId())
                ->delete();
        }

        $this->reset('password');

        Flux::toast(variant: 'success', text: __('Outras sessões foram revogadas.'));
    }

    public function render(): View
    {
        return view('livewire.settings.browser-sessions');
    }

    /**
     * @return array{
     *     id: string,
     *     is_current_device: bool,
     *     ip_address: string,
     *     browser: string,
     *     platform: string,
     *     device: string,
     *     device_icon: string,
     *     last_active: string,
     *     last_active_at: string
     * }
     */
    private function formatSession(stdClass $session, string $currentSessionId): array
    {
        $agent = $this->agentFor($session->user_agent ?? null);
        $sessionId = $this->sessionId($session->id ?? null);
        $lastActivity = CarbonImmutable::createFromTimestamp($this->timestamp($session->last_activity ?? null));

        return [
            'id' => $sessionId,
            'is_current_device' => hash_equals($currentSessionId, $sessionId),
            'ip_address' => $this->stringOrFallback($session->ip_address ?? null, 'IP desconhecido'),
            'browser' => $this->browserName($agent),
            'platform' => $this->platformName($agent),
            'device' => $this->deviceName($agent),
            'device_icon' => $this->deviceIcon($agent),
            'last_active' => $lastActivity->diffForHumans(),
            'last_active_at' => $lastActivity->format('d/m/Y H:i'),
        ];
    }

    private function agentFor(mixed $userAgent): Agent
    {
        $agent = new Agent;

        if (is_string($userAgent) && $userAgent !== '') {
            $agent->setUserAgent($userAgent);
        }

        return $agent;
    }

    private function browserName(Agent $agent): string
    {
        $browser = $agent->browser();

        if (! is_string($browser) || $browser === '') {
            return 'Navegador desconhecido';
        }

        $version = $agent->version($browser);

        return mb_trim($browser.' '.($version ?: ''));
    }

    private function platformName(Agent $agent): string
    {
        $platform = $agent->platform();

        if (! is_string($platform) || $platform === '') {
            return 'Sistema desconhecido';
        }

        $version = $agent->version($platform);

        return mb_trim($platform.' '.($version ?: ''));
    }

    private function deviceName(Agent $agent): string
    {
        if ($agent->isTablet()) {
            return 'Tablet';
        }

        if ($agent->isMobile()) {
            return 'Celular';
        }

        if ($agent->isDesktop()) {
            return 'Computador';
        }

        return 'Dispositivo desconhecido';
    }

    private function deviceIcon(Agent $agent): string
    {
        if ($agent->isTablet()) {
            return 'tablet_mac';
        }

        if ($agent->isMobile()) {
            return 'smartphone';
        }

        return 'desktop_windows';
    }

    private function canUseDatabaseSessions(): bool
    {
        return config('session.driver') === 'database'
            && Schema::hasTable($this->sessionTable());
    }

    private function sessionTable(): string
    {
        $table = config('session.table');

        return is_string($table) && $table !== '' ? $table : 'sessions';
    }

    private function stringOrFallback(mixed $value, string $fallback): string
    {
        return is_string($value) && $value !== '' ? $value : $fallback;
    }

    private function sessionId(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }

    private function timestamp(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }
}
