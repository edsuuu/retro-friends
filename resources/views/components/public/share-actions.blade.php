@props(['site'])

<div class="fixed bottom-gutter right-gutter z-40 flex flex-col gap-4">
    <button type="button" class="rounded-full border border-primary-container/20 bg-white p-4 text-primary shadow-lg hover:bg-primary-container hover:text-on-primary-container" x-data x-on:click="navigator.clipboard?.writeText('{{ $site->publicLink() }}')" title="Copiar link">
        <span class="material-symbols-outlined">link</span>
    </button>
    <a href="{{ route('pages.share', $site) }}" class="rounded-full bg-primary p-4 text-white shadow-lg hover:opacity-90" title="QR Code" wire:navigate>
        <span class="material-symbols-outlined">qr_code_2</span>
    </a>
</div>
