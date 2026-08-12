@props(['site', 'preview' => false, 'editable' => false])

<section @class(['group/cover relative flex h-[680px] items-center justify-center overflow-hidden md:h-[760px]'])>
    <div
        role="img"
        aria-label="{{ $site->title }}"
        style="background-image: linear-gradient(rgba(0,0,0,0.28), rgba(0,0,0,0.28)), url('{{ $site->coverImageUrl() }}')"
        @class([
            'retro-parallax absolute inset-0',
            'cursor-pointer' => $editable,
        ])
        @if ($editable)
            title="Clique para trocar a imagem de fundo"
            x-on:click="document.getElementById('background_image')?.click()"
        @endif
    ></div>

    @if ($editable)
        <button
            type="button"
            x-on:click="document.getElementById('background_image')?.click()"
            class="absolute right-6 top-6 z-20 inline-flex cursor-pointer items-center gap-2 rounded-full bg-black/60 px-4 py-2 font-label-md text-label-md text-white opacity-0 backdrop-blur transition-opacity duration-200 group-hover/cover:opacity-100"
        >
            <span class="material-symbols-outlined">photo_camera</span>
            Editar imagem
        </button>
    @endif

    <div class="relative z-10 mx-auto max-w-3xl px-margin-mobile text-center text-white">
        <span class="mb-6 block font-label-md text-label-md uppercase tracking-wider text-primary-container">{{ $site->type->label() }}</span>

        <h1
            @class([
                'mb-6 font-display-lg text-display-lg-mobile drop-shadow-lg md:text-display-lg',
                'cursor-text rounded outline-dashed outline-2 outline-offset-4 outline-transparent hover:outline-primary-container focus:outline-primary-container' => $editable,
            ])
            @if ($editable)
                contenteditable="plaintext-only"
                x-on:focus="$dispatch('abrir-secao', { secao: 'capa' })"
                x-on:blur="$wire.saveField('title', $event.target.innerText.trim())"
            @endif
        >{{ $site->title }}</h1>

        <p
            @class([
                'mx-auto max-w-xl font-body-lg text-body-lg opacity-95',
                'cursor-text rounded outline-dashed outline-2 outline-offset-4 outline-transparent hover:outline-primary-container focus:outline-primary-container' => $editable,
            ])
            @if ($editable)
                contenteditable="plaintext-only"
                x-on:focus="$dispatch('abrir-secao', { secao: 'capa' })"
                x-on:blur="$wire.saveField('people_names', $event.target.innerText.trim())"
            @endif
        >{{ implode(' • ', $site->people_names ?? []) ?: 'Uma página feita para guardar uma história especial.' }}</p>
    </div>
</section>
