<?php

declare(strict_types=1);

namespace App\Livewire\Client\Payments;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pagamentos')]
final class Index extends Component
{
    public function render(): View
    {
        /** @var Authenticatable&User $user */
        $user = Auth::user();

        return view('livewire.client.payments.index', [
            'payments' => $user->payments()
                ->with(['plan', 'coupleSite'])
                ->latest()
                ->get(),
        ]);
    }
}
