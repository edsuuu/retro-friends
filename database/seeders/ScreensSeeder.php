<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Enums\TicketStatus;
use App\Livewire\CoupleSites\CoupleSite as EditorCoupleSite;
use App\Models\CoupleSite;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Models\Plan;
use App\Models\Ticket;
use App\Models\UnauthorizedAccessLog;
use App\Models\User;
use App\Models\UserIpLog;
use App\Notifications\AccountCreated;
use App\Notifications\NewLoginDetected;
use App\Notifications\PurchaseCompleted;
use App\Notifications\TicketClosed;
use App\Notifications\TicketOpened;
use App\Notifications\TicketReplied;
use App\Services\CoupleSites\CoupleSitePublicationService;
use App\Services\Media\CoupleSitePhotoService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use RuntimeException;
use Throwable;

final class ScreensSeeder extends Seeder
{
    /**
     * Banco dos testes de tela (tests/screens). Espera banco vazio. As contas nascem com senha
     * aleatória, que vai junto com os endereços para storage/app/private/screens.json, fora do git.
     *
     * @throws Throwable
     */
    public function run(): void
    {
        throw_if(app()->isProduction(), RuntimeException::class, 'ScreensSeeder é só para teste de tela.');

        $this->call([Seeder001Roles::class, Seeder003PlansAndThemes::class]);

        $plan = Plan::query()->where('name', 'Completo')->sole();
        $password = Str::random(32);
        $client = $this->user('Cliente de Teste', 'cliente@example.com', $password, 'Cliente');
        $admin = $this->user('Administrador de Teste', 'administrador@example.com', $password, 'Administrador');

        $protected = $this->user('Conta com Dois Fatores', 'dois-fatores@example.com', $password, 'Cliente');
        resolve(EnableTwoFactorAuthentication::class)($protected);
        $protected->forceFill(['two_factor_confirmed_at' => now()])->save();

        $screens = [];

        foreach (CoupleSiteType::cases() as $type) {
            $site = $this->site($client, $type, 'Página de exemplo: '.$type->label(), 'publica-'.$type->value, 6);
            $this->payment($site, $plan, PaymentStatus::Approved);
            $site = resolve(CoupleSitePublicationService::class)->activate($site, $plan);

            $screens['publica-'.$type->value] = $site->publicLink();
        }

        $draft = $this->site($client, CoupleSiteType::Couple, 'Rascunho de exemplo', 'rascunho', 3);
        $pending = $this->site($client, CoupleSiteType::Friendship, 'Página esperando pagamento', 'pendente', 3);
        $pending->update(['status' => CoupleSiteStatus::PendingPayment, 'plan_id' => $plan->id]);
        $this->payment($pending, $plan, PaymentStatus::Pending);

        // Inativos para não entrarem na página inicial nem no editor. O preço do segundo muda no meio do teste.
        $offSale = Plan::query()->create(['name' => 'Preço recusado', 'price_cents' => 3490, 'photo_limit' => 5, 'features' => ['No ar por 1 ano'], 'is_active' => false, 'external_product_id' => 'exemplo_recusado', 'sync_status' => Plan::SYNC_STATUS_FAILED, 'sync_error' => 'Preço recusado']);
        $repriced = Plan::query()->create(['name' => 'Preço alterado', 'price_cents' => 2490, 'photo_limit' => 5, 'features' => ['No ar por 1 ano'], 'is_active' => false, 'external_product_id' => 'exemplo_alterado', 'sync_status' => Plan::SYNC_STATUS_SYNCED]);

        $ticket = Ticket::query()->create(['user_id' => $client->id, 'subject' => 'Dúvida de exemplo', 'status' => TicketStatus::Open]);
        $ticket->messages()->create(['user_id' => $client->id, 'from_admin' => false, 'body' => 'Como eu troco a foto da capa?']);
        $reply = $ticket->messages()->create(['user_id' => $admin->id, 'from_admin' => true, 'body' => "Abra a página no editor e vá até a etapa Capa.\nLá aparece o botão de enviar outra imagem."]);

        $access = $this->logs($client);

        foreach (array_keys(EditorCoupleSite::STEPS) as $step) {
            $screens['editor-'.$step] = route('pages.edit', [$draft, $step]);
        }

        $screens += [
            'previa' => route('pages.preview', $pending),
            'compartilhar' => route('pages.share', CoupleSite::query()->where('slug', 'publica-couple')->sole()),
            'checkout' => route('checkout', [$pending, $plan]),
            'checkout-fora-de-venda' => route('checkout', [$pending, $offSale]),
            'checkout-preco-alterado' => route('checkout', [$pending, $repriced]),
            'chamado' => route('tickets.show', $ticket),
        ];

        $emails = [
            'conta-criada' => (new AccountCreated)->toMail($client),
            'acesso-novo' => new NewLoginDetected($access)->toMail($client),
            'compra' => new PurchaseCompleted(Payment::query()->where('status', PaymentStatus::Approved)->firstOrFail())->toMail($client),
            'chamado-aberto' => new TicketOpened($ticket, 'Como eu troco a foto da capa?')->toMail($admin),
            'chamado-respondido' => new TicketReplied($reply)->toMail($client),
            'chamado-encerrado' => new TicketClosed($ticket)->toMail($client),
            'senha-nova' => new ResetPassword(Str::random(64))->toMail($client),
        ];

        Storage::disk('local')->put('screens.json', json_encode([
            'password' => $password,
            'recoveryCode' => $protected->recoveryCodes()[0],
            'screens' => $screens,
            'emails' => array_map(fn (MailMessage $mail): string => (string) $mail->render(), $emails),
        ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function user(string $name, string $email, string $password, string $role): User
    {
        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'email_verified_at' => now(),
            'password_set_manually' => true,
        ]);

        return $user->assignRole($role);
    }

    /**
     * Um registro para cada janela de detalhe do painel do administrador.
     */
    private function logs(User $client): UserIpLog
    {
        $agent = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1';
        $headers = ['accept-language' => 'pt-BR,pt;q=0.9', 'user-agent' => $agent];
        $device = ['ip' => '203.0.113.7', 'user_agent' => $agent, 'browser' => 'Safari', 'platform' => 'iOS', 'device' => 'iPhone', 'country' => 'BR', 'headers' => $headers];

        PaymentWebhookLog::query()->create([
            'gateway' => PaymentGateway::AbacatePay,
            'event_id' => 'evento_de_exemplo',
            'event_type' => 'checkout.completed',
            'external_payment_id' => 'exemplo_publica-couple',
            'status' => PaymentStatus::Approved,
            'payload' => ['id' => 'evento_de_exemplo', 'event' => 'checkout.completed', 'data' => ['checkout' => ['id' => 'exemplo_publica-couple', 'status' => 'PAID', 'url' => 'https://example.com/'.str_repeat('endereco-comprido-', 8)]]],
            'headers' => $headers,
            'processed' => true,
            'received_at' => now(),
            'processed_at' => now(),
        ]);

        UnauthorizedAccessLog::query()->create([
            ...$device,
            'user_id' => $client->id,
            'method' => 'GET',
            'url' => 'https://example.com/admin/usuarios?ordem=nome',
            'path' => '/admin/usuarios',
            'reason' => 'forbidden',
            'status_code' => 403,
            'query' => ['ordem' => 'nome'],
        ]);

        return UserIpLog::query()->create([...$device, 'user_id' => $client->id, 'city' => 'Recife', 'login_count' => 3, 'first_seen_at' => now()->subWeek(), 'last_seen_at' => now()]);
    }

    /**
     * @param  int<1, 6>  $photos
     *
     * @throws Throwable
     */
    private function site(User $user, CoupleSiteType $type, string $title, string $slug, int $photos): CoupleSite
    {
        $site = CoupleSite::query()->create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'people_names' => ['Pessoa Um', 'Pessoa Dois'],
            'main_date' => '2020-06-12',
            'message' => 'Mensagem de exemplo para conferir a tela, com acentuação e mais de uma linha no celular.',
            'slug' => $slug,
            'status' => CoupleSiteStatus::Draft,
            'music_url' => 'https://example.com/musica',
        ]);

        for ($index = 0; $index < $photos; $index++) {
            resolve(CoupleSitePhotoService::class)->store($site, $this->photo($type->value.' '.($index + 1), $index), $index, $index === 0);
        }

        return $site;
    }

    private function payment(CoupleSite $site, Plan $plan, PaymentStatus $status): void
    {
        Payment::query()->create([
            'user_id' => $site->user_id,
            'couple_site_id' => $site->id,
            'plan_id' => $plan->id,
            'gateway' => PaymentGateway::AbacatePay,
            'status' => $status,
            'amount_cents' => $plan->price_cents,
            'external_payment_id' => 'exemplo_'.$site->slug,
            'payment_method' => 'PIX',
            'paid_at' => $status === PaymentStatus::Approved ? now() : null,
        ]);
    }

    /**
     * Degradê de duas cores com o rótulo por cima: desenhado pequeno e ampliado, sem fonte externa.
     *
     * @param  int<0, 5>  $index
     *
     * @throws Throwable
     */
    private function photo(string $label, int $index): UploadedFile
    {
        $gradient = imagecreatetruecolor(2, 2);
        imagesetpixel($gradient, 0, 0, (int) imagecolorallocate($gradient, 190, 80 + $index * 20, 70));
        imagesetpixel($gradient, 1, 0, (int) imagecolorallocate($gradient, 230, 170, 90 + $index * 20));
        imagesetpixel($gradient, 0, 1, (int) imagecolorallocate($gradient, 60 + $index * 20, 90, 120));
        imagesetpixel($gradient, 1, 1, (int) imagecolorallocate($gradient, 40, 120 + $index * 15, 110));

        $small = imagescale($gradient, 160, 120, IMG_BILINEAR_FIXED);
        throw_if($small === false, RuntimeException::class, 'Não foi possível gerar a foto de exemplo.');
        imagestring($small, 5, 12, 52, $label, (int) imagecolorallocate($small, 255, 255, 255));

        $photo = imagescale($small, 1280, 960, IMG_NEAREST_NEIGHBOUR);
        throw_if($photo === false, RuntimeException::class, 'Não foi possível gerar a foto de exemplo.');

        ob_start();
        imagejpeg($photo, null, 80);

        return UploadedFile::fake()->createWithContent(Str::slug($label).'.jpg', (string) ob_get_clean());
    }
}
