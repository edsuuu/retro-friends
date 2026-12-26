{{-- Telas de entrada: formulário à esquerda e folha de álbum à direita; no celular a folha vira
     uma faixa curta no topo, com as fotos aparecendo por trás da dobra. --}}
<main class="flex flex-1 flex-col lg:grid lg:grid-cols-2">
    <div class="flex justify-end">
        <div class="mx-auto w-full max-w-[40rem] px-edge py-8 lg:mx-0 lg:flex lg:flex-col lg:justify-center lg:py-12">
            <div class="mx-auto w-full max-w-md lg:mx-0">{{ $slot }}</div>
        </div>
    </div>

    <aside aria-label="Exemplos de página" class="album-sheet order-first h-20 overflow-hidden px-edge pt-4 sm:h-32 lg:order-none lg:flex lg:h-auto lg:items-center lg:px-12 lg:py-12">
        <div class="mx-auto grid w-full max-w-[40rem] grid-cols-3 gap-3 lg:max-w-[min(40rem,62dvh)] lg:grid-cols-12 lg:gap-0">
            <x-ui.photo-frame class="develop lg:z-20 lg:col-span-10 lg:col-start-2 lg:row-start-1" src="/images/album/praia.svg" caption="Casal" :date="now()->format('d/m/Y')" turn="-2" />
            <x-ui.photo-frame class="develop lg:col-span-5 lg:row-start-2 lg:-mt-4" style="--order: 1" src="/images/album/bolo.svg" caption="Aniversário" ratio="1 / 1" turn="1.5" />
            <x-ui.photo-frame class="develop lg:z-10 lg:col-span-7 lg:col-start-6 lg:row-start-2 lg:-mt-8 lg:self-start" style="--order: 2" src="/images/album/estrada.svg" caption="Amizade" turn="3" />
        </div>
    </aside>
</main>
