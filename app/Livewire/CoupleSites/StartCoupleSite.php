<?php

declare(strict_types=1);

namespace App\Livewire\CoupleSites;

use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use App\Models\User;
use App\Services\CoupleSites\CoupleSiteService;
use App\Services\CoupleSites\DTO\CreateCoupleSiteData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Throwable;

final class StartCoupleSite extends Component
{
    public string $type = 'couple';

    public string $title = '';

    public function save(CoupleSiteService $siteService): void
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        $this->validate([
            'type' => ['required', Rule::enum(CoupleSiteType::class)],
            'title' => ['required', 'string', 'max:120'],
        ], [], ['type' => 'tipo da página', 'title' => 'título']);

        try {
            $site = $siteService->create($user, new CreateCoupleSiteData(
                type: CoupleSiteType::from($this->type),
                title: $this->title,
            ));
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao criar a página', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'user_id' => $user->id,
            ]);
            $this->addError('save', 'Não foi possível criar a página. Tente de novo em alguns instantes.');

            return;
        }

        $this->redirectRoute('pages.edit', [$site, 'modelo'], navigate: true);
    }

    public function render(): View
    {
        return view('livewire.couple-sites.start-couple-site', [
            'types' => array_map(fn (CoupleSiteType $type): array => [
                'value' => $type->value,
                'label' => $type->label(),
                'image' => new CoupleSite(['type' => $type])->typePhotos()[0] ?? '',
            ], CoupleSiteType::cases()),
        ]);
    }
}
