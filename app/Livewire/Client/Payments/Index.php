<?php

declare(strict_types=1);

namespace App\Livewire\Client\Payments;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * @property-read Collection<int, Payment> $payments
 */
#[Title('Pagamentos')]
final class Index extends Component
{
    /**
     * @return Collection<int, Payment>
     */
    #[Computed]
    public function payments(): Collection
    {
        /** @var Authenticatable&User $user */
        $user = Auth::user();

        return $user->payments()
            ->with(['plan', 'coupleSite'])
            ->latest()
            ->get();
    }

    public function render(): View
    {
        return view('livewire.client.payments.index', [
            'payments' => $this->payments,
        ]);
    }
}
