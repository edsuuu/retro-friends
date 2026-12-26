@props(['site', 'editable' => false])

<div>
    <section class="page-section">
        <div class="retro-container grid items-center gap-10 @5xl:grid-cols-12 @5xl:gap-16">
            <div class="@5xl:col-span-7">
                <p class="date-stamp mb-5">{{ $site->main_date ? 'aniversário, '.$site->main_date->translatedFormat('d \d\e F') : 'aniversário' }}</p>
                <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" :default="$site->typeCopy('section_title')" class="block font-title text-hero" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="mt-6 block max-w-prose text-subtitle font-normal whitespace-pre-wrap text-ink-2" />
            </div>

            <div class="photo-frame @5xl:col-span-5" style="--turn: 2">
                <x-public.cover :site="$site" :editable="$editable" class="aspect-square rounded-photo" />
            </div>
        </div>
    </section>

    <x-public.music-widget :site="$site" />

    <section class="page-section bg-paper-2">
        <div class="retro-container grid gap-10 @5xl:grid-cols-2 @5xl:items-center @5xl:gap-16">
            <div>
                <h2 class="font-title text-title">
                    @if ($site->yearsSinceMainDate() > 0)
                        Aos {{ $site->yearsSinceMainDate() }}, celebramos a beleza de quem você se tornou no caminho.
                    @else
                        Celebramos a beleza de quem você se tornou no caminho.
                    @endif
                </h2>
                <p class="mt-4 font-semibold text-stamp">{{ $site->peopleLabel() }}</p>
            </div>

            <x-public.stats :items="[[$site->yearsSinceMainDate(), 'ano|anos'], [$site->monthsSinceMainDate(), 'mês|meses'], [$site->daysSinceMainDate(), 'dia|dias']]" class="@2xl:!grid-flow-row @2xl:!divide-x-0 @2xl:!divide-y @2xl:[&>div]:!flex-row @2xl:[&>div]:!justify-between @2xl:[&>div]:!px-0" />
        </div>
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="mosaico" />
    <x-public.timeline :site="$site" :editable="$editable" variant="lista" />
</div>
