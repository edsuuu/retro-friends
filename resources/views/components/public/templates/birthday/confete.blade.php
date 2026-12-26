@props(['site', 'editable' => false])

<div>
    <section class="bg-album pb-12 text-on-album @3xl:pb-20">
        <div class="confetti" aria-hidden="true"></div>

        <div class="retro-container pt-4 @3xl:pt-8">
            <p class="text-subtitle">Hoje é dia de festa</p>
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Parabéns!" class="mt-2 block font-title text-[clamp(2.75rem,1.25rem+7cqi,8rem)] leading-none font-extrabold tracking-tight" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-4 block text-subtitle" />

            <x-public.stats :items="[[$site->monthsSinceMainDate(), 'mês de história|meses de história'], [$site->daysSinceMainDate(), 'dia|dias']]" class="mt-10 @3xl:mt-16" />
        </div>
    </section>

    <x-public.music-widget :site="$site" />

    <section class="page-section">
        <div class="retro-container">
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block max-w-5xl font-title text-title font-semibold whitespace-pre-wrap" />
        </div>
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
</div>
