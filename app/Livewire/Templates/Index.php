<?php

declare(strict_types=1);

namespace App\Livewire\Templates;

use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use Illuminate\View\View;
use Livewire\Component;

final class Index extends Component
{
    /**
     * @return array<int, array{type: string, label: string, templates: array<int, array{name: string, url: string, site: CoupleSite}>}>
     */
    private function groups(): array
    {
        /** @var array<string, array<string, string>> $configured */
        $configured = config()->array('public_site.templates');
        $groups = [];

        foreach ($configured as $type => $names) {
            $siteType = CoupleSiteType::from($type);
            $templates = [];

            foreach ($names as $template => $name) {
                $templates[] = [
                    'name' => $name,
                    'url' => route('templates.show', [$type, $template]),
                    'site' => CoupleSite::example($siteType, $template),
                ];
            }

            $groups[] = ['type' => $type, 'label' => $siteType->label(), 'templates' => $templates];
        }

        return $groups;
    }

    public function render(): View
    {
        return view('livewire.templates.index', ['groups' => $this->groups()]);
    }
}
