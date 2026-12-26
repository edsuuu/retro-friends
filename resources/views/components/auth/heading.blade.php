@props(['title'])

<header class="mb-6">
    <h1 class="font-title text-title text-ink">{{ $title }}</h1>
    <div class="mt-2 text-ink-2">{{ $slot }}</div>
</header>
