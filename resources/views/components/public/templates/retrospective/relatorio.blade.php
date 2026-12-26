@props(['site', 'editable' => false])

<div>
    <section class="page-section">
        <div class="page-width">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b-4 border-ink pb-6">
                <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="O ano em revisão" class="block max-w-4xl font-title text-hero" />

                @if ($site->main_date)
                    <p class="date-stamp mt-2">desde {{ $site->main_date->format('d/m/Y') }}</p>
                @endif
            </div>

            <x-public.stats :items="[
                [$site->daysSinceMainDate(), 'dia registrado|dias registrados'],
                $site->photos->isEmpty() ? null : [$site->photos->count(), 'foto|fotos'],
                $site->peopleCount() > 1 ? [$site->peopleCount(), 'pessoa|pessoas'] : null,
            ]" class="!border-t-0" />
        </div>
    </section>

    <section class="page-section !pt-0">
        <div class="page-width grid gap-6 @5xl:grid-cols-12 @5xl:gap-12">
            <h2 class="font-title text-title @5xl:col-span-4">O resumo</h2>
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block text-subtitle font-normal whitespace-pre-wrap @5xl:col-span-8" />
        </div>
    </section>

    <x-public.timeline :site="$site" :editable="$editable" variant="lista" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
</div>
