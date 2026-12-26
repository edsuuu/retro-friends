<?php

declare(strict_types=1);

namespace App\Livewire\Payments;

use App\Concerns\ProfileValidationRules;
use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Services\CoupleSites\CoupleSiteService;
use App\Services\Payments\DTO\CreatePaymentData;
use App\Services\Payments\Exceptions\PlanSaleException;
use App\Services\Payments\PaymentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * @property-read bool $nameLocked
 * @property-read bool $slugPending
 * @property-read bool $slugTaken
 * @property-read string $slugSuggestion
 */
#[Title('Checkout')]
final class Checkout extends Component
{
    use ProfileValidationRules;

    public CoupleSite $site;

    public Plan $plan;

    #[Locked]
    public int $shownPriceCents = 0;

    #[Locked]
    public ?int $previousPriceCents = null;

    public string $buyer_name = '';

    public string $buyer_email = '';

    public string $site_slug = '';

    public string $payment_method = 'pix';

    public bool $save_payment_details = false;

    public ?Payment $createdPayment = null;

    public string $coupon = '';

    public string $couponMessage = '';

    public int $discountCents = 0;

    /**
     * @throws Throwable
     */
    public function mount(CoupleSite $site, Plan $plan): void
    {
        throw_if($site->user_id !== Auth::id(), NotFoundHttpException::class);

        $user = Auth::user();
        throw_unless($user instanceof User, NotFoundHttpException::class);

        $site->load(['photos', 'coverPhoto']);
        $this->site = $site;

        $this->plan = $plan;
        $this->shownPriceCents = $plan->price_cents;
        $this->buyer_name = (string) $user->name;
        $this->buyer_email = (string) $user->email;
        $this->site_slug = $site->slug;
    }

    /**
     * Nome completo já cadastrado não se discute aqui — é o da conta. Só quem entrou pelo
     * Google com um nome solto precisa completar antes de pagar.
     */
    #[Computed]
    public function nameLocked(): bool
    {
        $pattern = mb_substr(self::FULL_NAME_REGEX, mb_strlen('regex:'));

        return preg_match($pattern, (string) Auth::user()?->name) === 1;
    }

    /**
     * Endereço ainda derivado do título: o usuário nunca escolheu como quer a URL.
     */
    #[Computed]
    public function slugPending(): bool
    {
        return preg_match(
            '/^'.preg_quote(Str::slug($this->site->title), '/').'(-\d+)?$/',
            $this->site->slug
        ) === 1;
    }

    /**
     * O endereço digitado já é de outra página. Antes isso era resolvido em silêncio pelo
     * uniqueSlug(), que devolvia "-2" e o usuário só descobria a URL depois de pagar.
     */
    #[Computed]
    public function slugTaken(): bool
    {
        $service = resolve(CoupleSiteService::class);
        $desired = $service->normalizeSlug($this->site_slug);

        return Str::slug($this->site_slug) !== '' && $desired !== $this->slugSuggestion;
    }

    #[Computed]
    public function slugSuggestion(): string
    {
        return resolve(CoupleSiteService::class)->uniqueSlug($this->site->user, $this->site_slug, $this->site);
    }

    public function useSuggestedSlug(): void
    {
        $this->site_slug = $this->slugSuggestion;

        unset($this->slugTaken, $this->slugSuggestion);
    }

    public function updatedSiteSlug(): void
    {
        unset($this->slugTaken, $this->slugSuggestion);
    }

    public function applyCoupon(): void
    {
        $code = mb_strtoupper(mb_trim($this->coupon));
        $percent = config('coupons.'.$code);

        if (! is_numeric($percent) || (int) $percent <= 0) {
            $this->discountCents = 0;
            $this->couponMessage = 'Cupom inválido.';

            return;
        }

        $percent = min((int) $percent, 100);
        $this->discountCents = (int) round($this->plan->price_cents * $percent / 100);
        $this->couponMessage = $percent.'% de desconto aplicado (-'.$this->formatCents($this->discountCents).').';
    }

    public function totalCents(): int
    {
        return max($this->plan->price_cents - $this->discountCents, 0);
    }

    public function formattedTotal(): string
    {
        return $this->formatCents($this->totalCents());
    }

    public function formattedDiscount(): string
    {
        return $this->formatCents($this->discountCents);
    }

    /**
     * Só entra na validação o que a tela deixou editar. E-mail vem sempre da conta; o nome,
     * da conta já atualizada quando o usuário precisou completá-lo aqui.
     *
     * Preço que mudou com a tela aberta não é cobrado: a tela passa a mostrar o novo, e o próximo envio confirma.
     */
    public function submit(PaymentService $paymentService, CoupleSiteService $siteService): mixed
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        $rules = [
            'payment_method' => ['required', 'in:pix,credit_card'],
            'save_payment_details' => ['boolean'],
        ];

        if (! $this->nameLocked) {
            $rules['buyer_name'] = $this->nameRules();
        }

        if ($this->slugPending) {
            $rules['site_slug'] = ['required', 'alpha_dash', 'max:120'];
        }

        /** @var array{payment_method: string, save_payment_details: bool} $validated */
        $validated = $this->validate($rules);

        if ($this->slugPending && $this->slugTaken) {
            $this->addError('site_slug', 'Este endereço já pertence a outra página. Disponível: '.$this->slugSuggestion.'.');

            return null;
        }

        if (! $this->nameLocked) {
            $user->forceFill(['name' => $this->buyer_name])->save();
        }

        if ($this->slugPending) {
            $siteService->updateSlug($this->site, $this->site_slug);
        }

        try {
            $this->createdPayment = $paymentService->createPayment(new CreatePaymentData(
                buyer: $user,
                site: $this->site,
                plan: $this->plan,
                shownPriceCents: $this->shownPriceCents,
                buyerName: (string) $user->name,
                buyerEmail: (string) $user->email,
                paymentMethod: (string) $validated['payment_method'],
                savePaymentDetails: (bool) $validated['save_payment_details'],
            ));
        } catch (PlanSaleException $planSaleException) {
            Log::channel('payments')->warning('[WARN] venda recusada pelo estado do plano', [
                'exception' => $planSaleException,
                'message' => $planSaleException->getMessage(),
                'file' => $planSaleException->getFile(),
                'line' => $planSaleException->getLine(),
                'plan_id' => $this->plan->id,
                'site_id' => $this->site->id,
            ]);

            if (! $this->plan->isOffSale()) {
                $this->previousPriceCents = $this->shownPriceCents;
                $this->shownPriceCents = $this->plan->price_cents;
            }

            return null;
        }

        $this->previousPriceCents = null;

        if (! $this->site->isPubliclyVisible()) {
            $this->site->update(['status' => CoupleSiteStatus::PendingPayment]);
        }

        session()->flash('status', 'Conclua o pagamento para publicar sua página automaticamente.');

        if (filled($this->createdPayment->checkout_url)) {
            return redirect()->away((string) $this->createdPayment->checkout_url);
        }

        return null;
    }

    private function formatCents(int $cents): string
    {
        return 'R$ '.number_format($cents / 100, 2, ',', '.');
    }

    public function render(): View
    {
        return view('livewire.payments.checkout', [
            'publicUrl' => CoupleSite::publicUrlFor($this->site->user_id, Str::slug($this->site_slug) ?: '...'),
            'offSale' => $this->plan->isOffSale(),
            'canChangePlan' => ! $this->site->isPubliclyVisible(),
            'price' => $this->formatCents($this->shownPriceCents),
            'previousPrice' => is_null($this->previousPriceCents) ? null : $this->formatCents($this->previousPriceCents),
        ]);
    }
}
