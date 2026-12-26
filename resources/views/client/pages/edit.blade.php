<x-layout title="Editar página" layout="client">
    <livewire:couple-sites.couple-site :site="request()->route('site')" :step="request()->route('etapa') ?? 'modelo'" />
</x-layout>
