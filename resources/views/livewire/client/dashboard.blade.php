<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-12 flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <h1 class="mb-2 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">Bem-vindo, {{ auth()->user()->name }}</h1>
            <p class="max-w-xl font-body-lg text-body-lg text-on-surface-variant">Aqui estão suas páginas criadas, rascunhos e links prontos para compartilhar.</p>
        </div>
        <x-ui.button href="{{ route('pages.create') }}">
            <span class="material-symbols-outlined">add</span>
            Criar nova página
        </x-ui.button>
    </header>

    <section class="mb-section-gap grid gap-gutter md:grid-cols-3">
        <div class="keepsake-card rounded-xl p-gutter">
            <p class="font-label-md text-label-md uppercase tracking-wider text-secondary">Total de páginas</p>
            <p class="font-display-lg text-headline-md text-primary">{{ $total }}</p>
        </div>
        <div class="keepsake-card rounded-xl p-gutter">
            <p class="font-label-md text-label-md uppercase tracking-wider text-secondary">Ativas</p>
            <p class="font-display-lg text-headline-md text-primary">{{ $active }}</p>
        </div>
        <div class="keepsake-card rounded-xl p-gutter">
            <p class="font-label-md text-label-md uppercase tracking-wider text-secondary">Pendentes</p>
            <p class="font-display-lg text-headline-md text-primary">{{ $pending }}</p>
        </div>
    </section>

    <section class="grid gap-8 md:grid-cols-2 xl:grid-cols-3">
        @forelse($sites as $site)
            <x-client.page-card :site="$site" />
        @empty
            <div class="keepsake-card col-span-full rounded-2xl border-dashed p-16 text-center">
                <span class="material-symbols-outlined mb-4 text-5xl text-primary">auto_stories</span>
                <h2 class="mb-3 font-headline-md text-headline-md text-primary">Sua primeira história começa aqui</h2>
                <p class="mx-auto mb-8 max-w-xl font-body-md text-body-md text-on-surface-variant">Crie uma página para uma data especial, uma amizade, um casal ou uma retrospectiva completa.</p>
                <x-ui.button href="{{ route('pages.create') }}">Criar página</x-ui.button>
            </div>
        @endforelse
    </section>
</main>
