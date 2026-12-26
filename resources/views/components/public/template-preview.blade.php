@props(['site', 'editable' => false])

<div
    {{ $attributes->class(['public-page', 'retro-editing' => $editable, 'page-over-photo' => $site->usesImageAsPageBackground()]) }}
    @if ($site->backgroundTheme()) data-theme="{{ $site->backgroundTheme() }}" @endif
    @style([
        'background-color: '.$site->backgroundColor() => $site->backgroundColor() !== '',
        'background-image: url('.$site->coverImageUrl().'); background-size: cover; background-position: center; background-attachment: fixed' => $site->usesImageAsPageBackground(),
    ])
>
    {{-- wire:key força o Livewire a jogar fora a árvore do template anterior em vez de tentar remendá-la. --}}
    <div wire:key="template-{{ $site->templateComponent() }}">
        <x-dynamic-component :component="$site->templateComponent()" :site="$site" :editable="$editable" />
    </div>
</div>
