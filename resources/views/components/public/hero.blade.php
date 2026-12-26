@props(['site', 'editable' => false])

<section>
    <x-public.cover :site="$site" :editable="$editable" class="flex min-h-[min(88svh,52rem)] items-end bg-album">
        <div class="cover-scrim relative z-10 w-full pt-32 pb-10 @3xl:pb-16">
            <div class="retro-container">
                @if ($site->main_date)
                    <p class="date-stamp mb-5 !text-date">{{ $site->main_date->format('d/m/Y') }}</p>
                @endif

                <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" class="block max-w-5xl font-title text-hero" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="implode(', ', $site->people_names ?? [])" default="Uma página feita para guardar uma história especial." class="mt-4 block text-subtitle font-normal" />
            </div>
        </div>
    </x-public.cover>
</section>
