@props(['site', 'editable' => false])

<div>
    <section class="pt-12 @3xl:pt-20">
        <div class="retro-container">
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" :default="$site->typeCopy('section_title')" class="block max-w-5xl font-title text-hero" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="mt-5 block max-w-3xl text-subtitle font-normal whitespace-pre-wrap text-ink-2" />

            <div class="photo-frame mt-8 @3xl:mt-12" style="--turn: 0">
                <x-public.cover :site="$site" :editable="$editable" class="h-[clamp(16rem,62svh,40rem)] rounded-photo" />
            </div>

            <x-public.stats :items="array_filter([
                [$site->daysSinceMainDate(), 'dia|dias'],
                $site->photos->isEmpty() ? null : [$site->photos->count(), 'foto|fotos'],
                [max($site->peopleCount(), 1), 'pessoa|pessoas'],
            ])" class="mt-8 @3xl:mt-12" />
        </div>
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="mosaico" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />

    {{-- Sem música escolhida, a seção só aparece no editor, para lembrar que ela existe. --}}
    @if ($site->music_url || $editable)
        <section class="page-section">
            <div class="retro-container grid gap-6 @5xl:grid-cols-2 @5xl:items-center @5xl:gap-16">
                <div>
                    <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="music.title" default="A trilha sonora" class="block font-title text-title" />
                    <x-public.editable-text tag="p" :site="$site" :editable="$editable" field="music.body" default="As músicas que deram ritmo aos melhores momentos desse período." class="mt-3 block max-w-prose text-ink-2" />
                </div>

                <x-public.music-widget :site="$site" />
            </div>
        </section>
    @endif

    <section class="page-section border-t bg-card">
        <div class="retro-container flex flex-col gap-6 @5xl:flex-row @5xl:items-center @5xl:justify-between">
            <div>
                <h2 class="font-title text-title">Preserve suas próprias memórias.</h2>
                <p class="mt-3 max-w-prose text-ink-2">Uma retrospectiva organizada como registro do ano e pronta para compartilhar.</p>
            </div>

            <x-ui.button href="{{ route('dashboard') }}">Começar minha retrospectiva</x-ui.button>
        </div>
    </section>
</div>
