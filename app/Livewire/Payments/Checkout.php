<?php

declare(strict_types=1);

namespace App\Livewire\Payments;

use App\DTOs\Payments\CreatePaymentData;
use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Services\Payments\PaymentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

#[Title('Checkout')]
final class Checkout extends Component
{
    public CoupleSite $site;

    public Plan $plan;

    public string $buyer_name = '';

    public string $buyer_email = '';

    public string $payment_method = 'pix';

    public bool $save_payment_details = false;

    public ?Payment $createdPayment = null;

    /**
     * @throws Throwable
     */
    public function mount(CoupleSite $site, Plan $plan): void
    {
        throw_if($site->user_id !== Auth::id(), NotFoundHttpException::class);

        $user = Auth::user();
        throw_unless($user instanceof User, NotFoundHttpException::class);

        $site->load(['theme', 'photos', 'coverPhoto']);
        $this->site = $site;

        $this->plan = $plan;
        $this->buyer_name = (string) $user->name;
        $this->buyer_email = (string) $user->email;
    }

    public function submit(PaymentService $paymentService): mixed
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        /** @var array{buyer_name: string, buyer_email: string, payment_method: string, save_payment_details: bool} $validated */
        $validated = $this->validate([
            'buyer_name' => ['required', 'string', 'max:120'],
            'buyer_email' => ['required', 'email', 'max:255'],
            'payment_method' => ['required', 'in:pix,credit_card'],
            'save_payment_details' => ['boolean'],
        ]);

        $this->createdPayment = $paymentService->createPayment(new CreatePaymentData(
            buyer: $user,
            site: $this->site,
            plan: $this->plan,
            buyerName: (string) $validated['buyer_name'],
            buyerEmail: (string) $validated['buyer_email'],
            paymentMethod: (string) $validated['payment_method'],
            savePaymentDetails: (bool) $validated['save_payment_details'],
        ));

        $this->site->update(['status' => CoupleSiteStatus::PendingPayment]);

        session()->flash('status', 'Checkout Abacate Pay criado. Conclua o pagamento para publicar sua página automaticamente.');

        if (filled($this->createdPayment->checkout_url)) {
            return redirect()->away((string) $this->createdPayment->checkout_url);
        }

        return null;
    }

    public function render(): View
    {
        return view('livewire.payments.checkout');
    }
}
