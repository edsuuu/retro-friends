@if(app()->environment('sandbox'))
    {{-- Estilo inline em vez de classes do Tailwind: a mesma faixa é usada no painel do
         Filament, que não carrega o CSS do site. --}}
    <style>
        :root { --sandbox-bar: 36px; }

        /* O laranja fica no html e a página desce com o canto arredondado por cima dele. */
        /* overflow no html tira do body a regra de propagar o overflow para a viewport,
           que é o que faria o canto arredondado deixar o conteúdo vazar. */
        html { background-color: #FEA94C; overflow: auto; }

        body[class] {
            margin-top: var(--sandbox-bar);
            min-height: calc(100dvh - var(--sandbox-bar));
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
            overflow: clip;
        }

        .sandbox-bar {
            position: fixed;
            inset: 0 0 auto 0;
            z-index: 2147483000;
            height: var(--sandbox-bar);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #FEA94C;
            gap: 12px;
            color: #1f1a17;
            font-size: 14px;
            font-weight: 600;
            line-height: 1;
        }

        .sandbox-bar span { padding: 3px 6px; border: 1.5px solid currentColor; border-radius: 4px; }
        @media (max-width: 400px) { .sandbox-bar span { display: none; } }

        /* Quem se prende no topo da tela (sidebar, topbar) começa abaixo da faixa. */
        .fixed.top-0, .fixed.inset-0, .fi-sidebar, .fi-topbar { top: var(--sandbox-bar); }
        .fixed.top-0.h-screen, .fi-sidebar { height: calc(100vh - var(--sandbox-bar)); }
        .sidebar-toggle { top: calc(1.25rem + var(--sandbox-bar)); }

        /* A sidebar é fixa: não acompanha o canto do body, então arredonda o seu. */
        .fixed.top-0.h-screen, .fi-sidebar { border-top-left-radius: 24px; }
    </style>

    <div class="sandbox-bar">
        <span>Sandbox</span>
        Você está em um ambiente de teste
    </div>
@endif
