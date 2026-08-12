@if(app()->environment('sandbox'))
    <div class="flex w-full shrink-0 items-center justify-between gap-3 bg-[#FEA94C] px-6 py-2 text-white">
        <p class="font-label-md text-caption font-semibold">Sandbox</p>
        <p class="font-label-md text-label-md font-semibold">Você está em um ambiente de teste</p>
        <p class="rounded-lg border border-white px-4 font-label-md text-label-md font-semibold">Dados de teste</p>
    </div>
@endif
