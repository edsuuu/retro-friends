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
use App\Models\Plan;
use App\Models\Ticket;
use App\Models\User;
use App\Services\CoupleSites\CoupleSitePublicationService;
use App\Services\Media\CoupleSitePhotoService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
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
        $this->user('Administrador de Teste', 'administrador@example.com', $password, 'Administrador');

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

        $ticket = Ticket::query()->create(['user_id' => $client->id, 'subject' => 'Dúvida de exemplo', 'status' => TicketStatus::Open]);
        $ticket->messages()->create(['user_id' => $client->id, 'from_admin' => false, 'body' => 'Como eu troco a foto da capa?']);

        foreach (array_keys(EditorCoupleSite::STEPS) as $step) {
            $screens['editor-'.$step] = route('pages.edit', [$draft, $step]);
        }

        $screens += [
            'previa' => route('pages.preview', $pending),
            'compartilhar' => route('pages.share', CoupleSite::query()->where('slug', 'publica-couple')->sole()),
            'checkout' => route('checkout', [$pending, $plan]),
            'chamado' => route('tickets.show', $ticket),
        ];

        Storage::disk('local')->put('screens.json', json_encode([
            'password' => $password,
            'recoveryCode' => $protected->recoveryCodes()[0],
            'screens' => $screens,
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
