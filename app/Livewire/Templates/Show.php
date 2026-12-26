<?php

declare(strict_types=1);

namespace App\Livewire\Templates;

use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

final class Show extends Component
{
    #[Locked]
    public string $type = '';

    #[Locked]
    public string $template = '';

    public function mount(string $type, string $template): void
    {
        abort_unless(array_key_exists($template, $this->names($type)), 404);

        $this->type = $type;
        $this->template = $template;
    }

    /**
     * @return array<string, string>
     */
    private function names(string $type): array
    {
        /** @var array<string, array<string, string>> $templates */
        $templates = config()->array('public_site.templates');

        return $templates[$type] ?? [];
    }

    public function render(): View
    {
        $names = $this->names($this->type);
        $type = CoupleSiteType::from($this->type);

        return view('livewire.templates.show', [
            'site' => CoupleSite::example($type, $this->template),
            'name' => $names[$this->template],
            'typeLabel' => $type->label(),
            'others' => array_diff_key($names, [$this->template => '']),
        ]);
    }
}
