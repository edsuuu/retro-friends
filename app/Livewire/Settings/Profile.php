<?php

declare(strict_types=1);

namespace App\Livewire\Settings;

use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Services\Auth\GoogleAuthService;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * @property-read bool $googleLinked
 * @property-read bool $canUnlinkGoogle
 */
#[Title('Configurações de Perfil')]
final class Profile extends Component
{
    use ProfileValidationRules;

    public string $name = '';

    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->name = $user->name;
        $this->email = $user->email;
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return false;
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return true;
    }

    #[Computed]
    public function googleLinked(): bool
    {
        /** @var User $user */
        $user = Auth::user();

        return filled($user->google_id);
    }

    /**
     * Desvincular só é seguro para quem tem senha própria: sem ela o Google é o único
     * caminho de entrada e o usuário se trancaria para fora.
     */
    #[Computed]
    public function canUnlinkGoogle(): bool
    {
        /** @var User $user */
        $user = Auth::user();

        return $this->googleLinked && (bool) $user->password_set_manually;
    }

    public function unlinkGoogle(GoogleAuthService $service): void
    {
        if (! $this->canUnlinkGoogle) {
            return;
        }

        /** @var User $user */
        $user = Auth::user();

        $service->unlink($user);

        unset($this->googleLinked, $this->canUnlinkGoogle);

        Flux::toast(variant: 'success', text: __('Conta Google desvinculada.'));
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->validate([
            'name' => $this->nameRules(),
        ]);

        $user->name = $this->name;
        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $this->redirectIntended(default: route('dashboard', absolute: false));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('livewire.settings.profile');
    }
}
