<main class="retro-container py-8 md:py-14">
    <x-ui.button variant="ghost" href="{{ route('dashboard') }}" class="mb-6 !px-0">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        Minhas páginas
    </x-ui.button>

    @if ($site->isPubliclyVisible())
        <div class="grid gap-8 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-7">
                <h1 class="font-title text-title">Sua página está pronta para compartilhar</h1>
                <p class="mt-3 max-w-prose text-ink-2">Copie o link, mostre o QR Code ou envie por mensagem.</p>

                <div
                    class="mt-8 space-y-4"
                    x-data="{
                        copied: false,
                        canShare: 'share' in navigator,
                        link: @js($site->publicLink()),
                        async copy() {
                            {{-- Sem permissão ou fora de https a cópia falha: o link fica selecionado para copiar à mão. --}}
                            try {
                                await navigator.clipboard.writeText(this.link);
                                this.copied = true;
                                setTimeout(() => this.copied = false, 2000);
                            } catch {
                                this.$refs.link.select();
                            }
                        },
                        share() {
                            navigator.share({ title: @js($site->title), url: this.link }).catch(() => {});
                        },
                    }"
                >
                    <div>
                        <label for="public-link" class="field-label">Link da página</label>
                        <input id="public-link" x-ref="link" type="text" readonly value="{{ $site->publicLink() }}" class="field-control font-mono" x-on:focus="$el.select()">
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        <x-ui.button x-on:click="copy()">
                            <span class="material-symbols-outlined" aria-hidden="true" x-text="copied ? 'check' : 'content_copy'">content_copy</span>
                            <span aria-live="polite" x-text="copied ? 'Link copiado' : 'Copiar link'">Copiar link</span>
                        </x-ui.button>

                        <x-ui.button variant="secondary" x-cloak x-show="canShare" x-on:click="share()">
                            <span class="material-symbols-outlined" aria-hidden="true">share</span>
                            Compartilhar
                        </x-ui.button>

                        <a href="https://wa.me/?text={{ urlencode($site->publicLink()) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                            Enviar no WhatsApp<span class="sr-only">, abre em outra aba</span>
                        </a>
                    </div>
                </div>

                <section class="mt-10 flex flex-col gap-5 border-t pt-8 sm:flex-row sm:items-center">
                    {{-- Fundo branco nos dois temas: a câmera precisa do contraste. --}}
                    <button type="button" class="size-44 shrink-0 rounded-photo border bg-white p-2" onclick="document.getElementById('qr-code').showModal()" aria-label="Ampliar o QR Code">
                        <img src="{{ $qrCode }}" alt="" class="size-full object-contain">
                    </button>

                    <div>
                        <h2 class="font-title text-subtitle">QR Code</h2>
                        <p class="mt-2 max-w-prose text-ink-2">Coloque em convites, presentes ou cartões. A câmera do celular abre a página.</p>
                    </div>
                </section>
            </div>

            <aside class="lg:col-span-5">
                <div class="photo-frame mx-auto max-w-md lg:mx-0 lg:ml-auto" style="--turn: 1.5">
                    <img src="{{ $site->coverImageUrl() }}" alt="" class="aspect-[4/3]">
                    <div class="px-1 pt-4 pb-2">
                        <h2 class="font-title text-subtitle [overflow-wrap:anywhere]">{{ $site->title }}</h2>
                        <p class="mt-1 line-clamp-3 text-ink-2 [overflow-wrap:anywhere]">{{ $site->message }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row lg:justify-end">
                    <x-ui.button variant="secondary" href="{{ route('pages.edit', $site) }}">Editar a página</x-ui.button>
                    <x-ui.button variant="secondary" href="{{ $site->publicLink() }}">Abrir a página</x-ui.button>
                </div>
            </aside>
        </div>

        <x-ui.modal id="qr-code" title="QR Code">
            <img src="{{ $qrCode }}" alt="QR Code da página" class="w-full rounded-photo border bg-white p-4">
            <p class="mt-4 text-ink-2">Aponte a câmera do celular.</p>
        </x-ui.modal>
    @else
        <h1 class="font-title text-title">Finalize o pagamento para compartilhar</h1>
        <p class="mt-3 max-w-prose text-ink-2">
            Sua página ainda está em {{ mb_strtolower($site->status->label()) }}. O link e o QR Code aparecem aqui depois da confirmação do pagamento.
        </p>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <x-ui.button href="{{ route('pages.edit', [$site, 'publicar']) }}">Escolher plano e pagar</x-ui.button>
            <x-ui.button variant="secondary" href="{{ route('pages.preview', $site) }}">Ver a prévia</x-ui.button>
        </div>
    @endif
</main>
