@props(['id', 'title'])

<section id="{{ $id }}" class="scroll-mt-20 border-t py-10 first:border-t-0 first:pt-0 md:py-14">
    <h2 class="font-title text-title">{{ $title }}</h2>

    @isset($intro)
        <p class="mt-2 max-w-prose text-ink-2">{{ $intro }}</p>
    @endisset

    <div class="mt-8">{{ $slot }}</div>
</section>
