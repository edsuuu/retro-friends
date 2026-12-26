# Plano do redesign — Retro Friends

Branch: `work/redesign`. Nada de PR (o `automerge.yml` junta sozinho e a `main` vai para o servidor) e nada de
push na `main`. `automerge.yml` e `deploy.yml` não mudam.

## 1. Objetivo

1. Design system próprio, com página viva (`/design-system`) de tokens e componentes funcionando.
2. Telas separadas onde hoje está amontoado, principalmente o editor (uma gaveta com 8 seções, 562 linhas de
   blade e 935 de classe).
3. Celular primeiro: 320 px sem rolagem lateral, alvo de toque de 44 px, contraste AA, teclado, foco visível,
   `prefers-reduced-motion`.
4. Área de conteúdo no painel admin: quem já é "Administrador" edita textos da landing, FAQ, rodapé e textos
   padrão das páginas sem mexer em código.
5. Prova de tela no GitHub Actions com Playwright (Chromium, Firefox, WebKit, 320 a 1920 px), fotos como artefato.

Fora do objetivo: trocar gateway, mudar preço, mudar regra de plano, mexer nos e-mails, reescrever o Filament.

## 2. O que foi executado no planejamento (prova de base)

| Comando | Resultado |
| --- | --- |
| `composer install` (sem credencial do Flux) | instalou. O `composer.lock` só tem o `livewire/flux` gratuito, vindo do GitHub. O workflow de telas não precisa de segredo nenhum. |
| `pnpm install --frozen-lockfile` e `pnpm run build` | build em 5,95 s |
| `php artisan test --compact` como está no repositório | 27 de 123 passam; 96 erros "Unsupported cipher or incorrect key length" |
| mesmo comando com `APP_KEY` válida no ambiente | 123 de 123 passam, 385 asserções |
| `migrate --seed` em sqlite + `artisan serve` + `curl` | `/` 200, `/admin/login` 200, `/painel` 302, página demo 200 em `/{id do dono}/memorias/ana-gabriel` |
| `gh api .../environments/Testing` | sem regra de proteção e sem política de branch: workflow da branch pode usar |

Não testado: nenhuma tela foi aberta em navegador (proibido neste computador). Tudo de tamanho, toque e
rolagem abaixo saiu de leitura do código e vira prova só na etapa 1, no Actions. Também não foi verificado por que
o `tests.yml` passa nos PRs com a chave inválida do `.env.testing`.

## 3. Defeitos achados

### Segurança e dinheiro (corrigir na etapa 1)

| # | Onde | Defeito |
| --- | --- | --- |
| D1 | `database/seeders/Seeder002AdminUser.php:17` | Senha dos administradores escrita no código de um repositório público, e o seeder a regrava a cada execução. Também está no histórico (commits `7d8ee05` e `b380f6d`). |
| D2 | `app/Livewire/Payments/Checkout.php:132` e `:203` | Cupom é só visual. A tela mostra desconto e total menor, mas `createPayment` manda só o produto do plano: o gateway cobra o preço cheio. |
| D3 | `app/Livewire/Payments/Checkout.php:213` | Todo envio do checkout põe a página em "pagamento pendente", inclusive uma já publicada: abrir o checkout de uma página ativa e enviar tira a página do ar. |
| D4 | `app/Livewire/CoupleSites/CoupleSite.php:124-126` | `normalizeTemplate()` grava no site antes da checagem de dono. Quem abre o editor da página de outro leva 404, mas a escrita já aconteceu. |
| D5 | `app/Livewire/CoupleSites/CoupleSite.php:565`, `:633`, `:694`, `:757` | Mensagem da exceção vai para a tela do cliente. |
| D6 | `.env.testing:3` | `APP_KEY` inválida: a suíte não roda em máquina limpa. |
| D7 | `database/seeders/Seeder004DemoPages.php:79` | Grava `public_url` em `/p/{slug}`, rota que não existe mais. O link de compartilhar das páginas demo dá 404. |

### Tela e uso

| # | Onde | Defeito |
| --- | --- | --- |
| T1 | `resources/views/layouts/app.blade.php:39` e `:65`, `resources/views/auth/*.blade.php` | Telas de entrada com `overflow-hidden` no body e `h-screen`: em celular baixo (ou com teclado aberto) o cadastro fica cortado, sem rolagem. |
| T2 | `resources/css/app.css:26-46` | Escala miúda: corpo 14 px, legenda 12 px, rótulo 13 px. O dono já recusou texto miúdo. |
| T3 | `resources/css/app.css:218-226` | Campo com `opacity: 0.6` e placeholder de 12 px: texto digitado fica perto de 4,4:1 e o placeholder perto de 2:1. |
| T4 | `resources/css/app.css:281-283` e chips/ícones nas telas | Alvos abaixo de 44 px: botão padrão ~40 px, filtros do painel ~29 px (`dashboard.blade.php:54`), ícones do editor ~30 px (`couple-site.blade.php:378-390`), checkbox de 14 px. |
| T5 | `components/public/hero.blade.php:22`, `gallery.blade.php:53`, `timeline.blade.php:38`, `templates/couple/polaroid.blade.php:10` | Controles de trocar foto só aparecem no hover: no celular não existem. |
| T6 | `livewire/couple-sites/couple-site.blade.php` inteiro | No celular o editor é uma gaveta de tela cheia por cima da página: não dá para ver o que se edita. Plano, modelo, capa, mensagem, contador, galeria, linha do tempo, extras, seletor de foto e modal de pagamento na mesma tela. |
| T7 | `CoupleSite.php:112-121` | `GET /paginas/criar` cria um rascunho vazio a cada visita. |
| T8 | `CoupleSite.php:524-567` e ramos `isEditing === false` de `rules()` (`:877-893`) | Código morto: o `mount` sempre cria o rascunho, então o ramo de criação e os campos "obrigatórios ao criar" nunca rodam. |
| T9 | `couple-site.blade.php:133` e `:348` | Página sem plano escolhido mostra "Fotos ilimitadas no seu plano". |
| T10 | `components/public/gallery.blade.php:44-50` | Foto abre a tela cheia só com clique de mouse: é `<img>`, sem teclado. A tela cheia não prende o foco nem tem `role="dialog"`. |
| T11 | `resources/js/lightbox.js` | Animações ignoram `prefers-reduced-motion` (o parallax respeita). |
| T12 | `components/public/music-widget.blade.php:4` | `bg-white/90` fixo com texto de tema: no escuro fica texto claro em fundo branco. "Nossa música" aparece até em aniversário. Fixo no canto, cobre conteúdo no celular. |
| T13 | `components/public/share-actions.blade.php` | Componente vazio (só `@props`), chamado nos 12 modelos. |
| T14 | `livewire/couple-sites/share-couple-site.blade.php:98` | Botão "Instagram" não faz nada. Link do WhatsApp (`:97`) abre nova aba sem `rel`. |
| T15 | `components/ui/footer.blade.php:9-11` | Privacidade, Termos e Contato apontam para `#`. |
| T16 | `livewire/landing.blade.php:25-31` | Números inventados na vitrine ("864 dias juntos", "48 fotos"). `components/ui/price-card.blade.php:8` afirma "MAIS ESCOLHIDO" sem dado que sustente. |
| T17 | `config/public_site.php` (22 endereços), `auth/login.blade.php`, `auth/register.blade.php`, `landing.blade.php:18` | Fotos puxadas do Unsplash em tempo de execução. As fontes já foram trazidas para o domínio por esse motivo; as imagens não. |
| T18 | `resources/views/pages/public-site.blade.php:1` | Título da aba é sempre "Página pública"; sem descrição nem imagem para o cartão de link do WhatsApp. |
| T19 | `livewire/client/payments/index.blade.php:14-15` | Tabela com rolagem lateral no celular. |
| T20 | `components/ui/status-badge.blade.php:5-7`, `livewire/auth/login.blade.php:8`, `preview-couple-site.blade.php:5` | Cores fixas (emerald, amber, red) fora dos tokens: não acompanham o tema escuro. |
| T21 | `components/ui/sandbox-banner.blade.php:28-29` | Branco sobre `#FEA94C`: 1,91:1. |
| T22 | `resources/views/dashboard.blade.php`, `welcome.blade.php`, `components/sidebar.blade.php`, `components/app-logo*.blade.php`, `views/flux/**` | Sobras do modelo inicial, sem rota. |
| T23 | `README.md`, `CLAUDE.md` | README ainda é o do modelo ("Laravel Template Architecture"). `CLAUDE.md` cita `ThemeResource`, `PlanType` e `theme_id`, que não existem. |
| T24 | `tests.yml` usa `npm i`, `package.json` declara pnpm, e há `package-lock.json` e `pnpm-lock.yaml` | Dois gerenciadores para o mesmo projeto. |

## 4. Desenho

### 4.1 Direção: "papel e carimbo"

O produto guarda lembranças. A cara atual (terracota + serifada + cartões iguais) é a de qualquer modelo. A
direção nova vem do objeto físico: foto revelada, papel de álbum, data carimbada no canto.

- **Papel**: fundo creme com grão leve (SVG embutido, sem imagem externa). Cartão é papel mais claro, com borda
  de 1 px e sombra curta, sem vidro e sem gradiente.
- **Carimbo**: uma cor de ação só, vermelho-tijolo. Verde-filme para estado bom. Amarelo de data de câmera só
  como enfeite ou sobre fundo escuro.
- **Data carimbada**: datas, contadores e números em fonte monoespaçada, como o carimbo da câmera.
- **Moldura de foto**: foto sempre dentro de moldura (borda de papel), com leve giro só onde há espaço; giro
  zerado com `prefers-reduced-motion`.
- **Largura cheia**: conteúdo até 1280 px, grade de 12 colunas a partir de 1024 px. Nada de coluna de 640 px
  sozinha em tela de 1920.

### 4.2 Tokens (ponto de partida, contraste já calculado)

| Token | Claro | Escuro | Contraste do par de texto |
| --- | --- | --- | --- |
| `--paper` | `#f6f1e7` | `#151210` | |
| `--paper-2` | `#ece4d4` | `#1e1a17` | |
| `--card` | `#fffdf8` | `#241f1b` | |
| `--ink` | `#1f1a17` | `#f1e9dc` | 15,3:1 / 15,5:1 sobre `--paper` |
| `--ink-2` | `#5a4f47` | `#b9ab9b` | 7,1:1 / 8,3:1 sobre `--paper`; 6,3:1 no pior fundo |
| `--line` | `#8a7d70` | `#8d8072` | 3,5:1 / 4,9:1 (borda de controle, pede 3:1) |
| `--stamp` | `#b3361a` | `#ff8a65` | 5,4:1 / 8,1:1 sobre `--paper`; 4,8:1 no pior fundo |
| `--on-stamp` | `#fffdf8` | `#2a0f06` | 6,0:1 / 7,8:1 sobre `--stamp` |
| `--film` | `#1f5c4a` | `#7fd1b5` | 6,9:1 / 10,4:1 |
| `--date` | `#f2a516` | `#f2a516` | só enfeite ou sobre escuro (8,4:1 sobre tinta) |
| `--danger` / `--ok` / `--warn` | `#a3161c` / `#1d6b3a` / `#8a5300` | `#ff9a8f` / `#7ed39a` / `#f0b65a` | todos acima de 6:1 sobre `--card` |

- **Tipografia** (baixadas no build pelo `bunny()` que o `vite.config.js` já usa): título em Bricolage
  Grotesque 600/800, texto em Instrument Sans 400/500/600 (já está no build), números em DM Mono 400/500.
  Saem Inter e Playfair Display.
- **Escala fluida** com `clamp()`: texto 16 → 18 px, pequeno 14 px (piso; nada abaixo), título de seção
  28 → 44 px, título de página 36 → 72 px. Altura de linha 1,5 no texto e 1,05 a 1,2 nos títulos.
- **Espaço**: 4, 8, 12, 16, 24, 32, 48, 64, 96. Margem lateral 16 px no celular, 24 em 768, 48 em 1280.
- **Raio**: 4 (foto), 10 (controle), 16 (cartão). **Sombra**: duas, curta e de destaque.
- **Movimento**: 120 ms (toque), 240 ms (painel), 480 ms (entrada); curva `cubic-bezier(.2,.7,.2,1)`. Tudo
  zerado em `@media (prefers-reduced-motion: reduce)`.
- **Toque**: `--tap: 44px` como altura e largura mínimas de todo controle.
- **Foco**: `:focus-visible` com contorno de 2 px em `--stamp` e afastamento de 2 px, em todo elemento.
- Tema: `[data-theme]` e classe `.dark`, que o `layouts/app.blade.php` já aplica antes da primeira pintura.

### 4.3 Componentes (Blade, em `resources/views/components/ui` e `form`)

Reaproveitar os nomes que já existem; criar só o que falta.

| Componente | Estados |
| --- | --- |
| `ui.button` (existe) | primário, secundário, discreto, perigo; carregando; desabilitado; só ícone com `aria-label` |
| `form.input`, `form.textarea`, `form.file-upload` (existem) | normal, foco, erro, travado, com ajuda. Caixa fechada de 48 px no lugar da linha de baixo. |
| `form.choice` (novo) | rádio e caixa de seleção em cartão de 44 px ou mais |
| `ui.card`, `ui.photo-frame` (novos) | papel; moldura com legenda e data carimbada |
| `ui.status-badge` (existe) | cores pelos tokens |
| `ui.notice` (novo) | sucesso, aviso, erro, neutro: troca os blocos soltos de `session('status')` |
| `ui.modal` (novo) | `<dialog>` nativo: foco preso e Esc sem JavaScript próprio. Troca os 5 modais montados à mão. |
| `ui.steps` (novo) | passos do editor: barra no topo no celular, lista lateral no desktop |
| `ui.empty` (novo) | estado vazio com ação |
| `ui.navbar`, `ui.footer`, `ui.price-card`, `ui.faq-item` (existem) | `faq-item` vira `<details>` |
| `client.shell` (no lugar de `client.sidebar`) | celular: barra inferior fixa com 4 destinos; desktop: lateral |

### 4.4 Mapa de telas

Rotas novas são acréscimo; as atuais continuam respondendo.

**Públicas**

| Rota | Tela | Mudança |
| --- | --- | --- |
| `/` | Landing | Dobra com um modelo real renderizado no lugar da foto de banco e dos números inventados; passos; planos; perguntas; chamada final. Texto vem da área de conteúdo. |
| `/modelos` (nova) | Galeria dos 12 modelos | Sai da landing a seção "Exemplos de uso". |
| `/modelos/{tipo}/{modelo}` (nova) | Demonstração de um modelo | Renderiza o modelo com conteúdo de exemplo marcado como exemplo, sem salvar nada. |
| `/entrar`, `/cadastro`, senha, verificação, dois fatores | Entrada | Uma coluna com rolagem no celular; duas colunas a partir de 1024 px. |
| `/{id}/memorias/{slug}` | Página pública | Mesmos 12 modelos, redesenhados com os tokens. Título e cartão de link próprios. |
| `/conta-bloqueada`, 404, 419, 500 | Avisos | Mesma casca. |
| `/design-system` (nova) | Design system vivo | Público em ambiente local e de teste; em produção só para "Administrador". |

**Cliente** (com `auth`)

| Rota | Tela | Mudança |
| --- | --- | --- |
| `/painel` | Minhas páginas | Cartões; filtros em faixa com rolagem própria; números em linha. |
| `/paginas/criar` | Nova página | Vira tela de verdade: escolhe o tipo e o título, e só o envio cria o rascunho (T7). |
| `/paginas/editar/{site}/{etapa?}` | Editor em 5 telas | `modelo`, `capa`, `fotos`, `momentos`, `publicar`. Sem etapa, abre `modelo`. |
| `/paginas/previa/{site}` | Prévia | Só a página e uma barra de voltar. Os planos saem daqui e vão para `publicar`. |
| `/paginas/compartilhar/{site}` | Compartilhar | QR, link, WhatsApp. Sem o botão morto. |
| `/pagamentos/{site}/{plano}` | Checkout | Uma coluna no celular, resumo fixo no desktop. |
| `/pagamentos`, `/ajuda`, `/ajuda/{ticket}`, `/configuracoes/*` | Pagamentos, ajuda, conta | Tabela vira lista de cartões abaixo de 768 px. |

**O editor em 5 telas** (o mesmo componente Livewire `CoupleSites\CoupleSite`, com a etapa vindo da rota; cada
etapa é um blade em `resources/views/livewire/couple-sites/steps/`):

| Etapa | Campos (todos já existem) |
| --- | --- |
| `modelo` | tipo da página, modelo |
| `capa` | título, nomes, imagem de fundo, cor de fundo, fundo na página inteira, mensagem |
| `fotos` | envio, ordem, remoção, escolha por posição e recorte |
| `momentos` | data principal e rótulo do contador, capítulos da linha do tempo, mostrar ou esconder seções |
| `publicar` | endereço, música, plano, salvar e ir para o pagamento |

- Celular: a etapa ocupa a tela; "Ver página" abre a prévia em tela cheia e volta. Barra inferior com Voltar,
  Ver página e Continuar.
- A partir de 1024 px: formulário à esquerda (420 px) e a página viva à direita, como hoje.
- A edição direta no texto da página continua onde existe. Os botões de trocar foto ficam sempre visíveis em
  tela de toque (`@media (hover: none)`).

**Admin** (Filament, `/admin`, papel "Administrador")

| Tela | O que edita |
| --- | --- |
| Conteúdo do site (nova página do Filament) | Landing (chamada, texto, botões, passos, perguntas, chamada final), rodapé (rótulo e endereço de cada link; link sem endereço não aparece), selo do plano em destaque, textos padrão por tipo de página (os de `config/public_site.php`). |
| Planos (existe) | sem mudança |

O valor padrão de cada campo é o texto de hoje, lido do `config`. Sem nada salvo, a produção mostra o que já mostra.

### 4.5 Migrations (todas aditivas)

| Migration | O que faz |
| --- | --- |
| `create_site_contents_table` | Tabela nova `site_contents`: `id`, `key` (string, única), `value` (json), `timestamps`. Nenhuma tabela existente muda; tabela vazia significa "use o padrão do config". |

Nenhuma outra. A etapa do editor não precisa de coluna: fica na URL.

## 5. Etapas

Regras que valem para todas: build, instalação e suíte passam por
`python3 <pasta do programa>/bin/vez pesado 1 <comando>`; nenhum navegador abre neste computador; commits
pequenos de uma linha, em português, sem coautor; conferir `git remote -v` e `git branch --show-current` antes
de cada push; push só de `work/redesign`, sem force; juntar mudanças antes de enviar. Código e classes em
inglês, texto de tela em português. Ordem dos métodos do Livewire: `mount()` primeiro, `render()` por último,
sem `@php` no blade (regra de `.claude/agents/livewire-standards-enforcer.md`).

### Etapa 1 — Rede de prova e defeitos de segurança e dinheiro

Ataca primeiro o maior risco: sem o workflow de telas não há como provar nada do redesign.

Arquivos:

- `.github/workflows/screens.yml` (novo). Gatilho: `push` em `work/redesign` e `workflow_dispatch`. Sem
  `environment` e sem segredo. Dois trabalhos:
  - `check`: PHP 8.4, Node 22, `composer install`, `pnpm install --frozen-lockfile`, `pnpm run build`,
    `cp .env.example .env`, `php artisan key:generate`, `composer check`.
  - `screens`: mesma preparação, sqlite em arquivo, `php artisan migrate --force`,
    `php artisan db:seed --class=ScreensSeeder --force`, `php artisan serve` em segundo plano,
    `npx playwright install --with-deps`, roda `tests/screens`, e sobe `tests/screens/shots/**` com
    `actions/upload-artifact` (sempre, mesmo com falha).
- `tests/screens/package.json`, `playwright.config.ts`, `screens.spec.ts` (novos, isolados do `package.json` do
  app). Dependências: `@playwright/test` e `@axe-core/playwright`. Projetos: chromium, firefox, webkit.
  Larguras: 320, 375, 768, 1024, 1440, 1920. Para cada rota da lista, em cada largura e navegador:
  1. foto da página inteira em `shots/{navegador}/{largura}/{tela}.png`;
  2. `document.documentElement.scrollWidth <= clientWidth` (sem rolagem lateral);
  3. nenhum erro no console;
  4. só em chromium: axe com as regras `color-contrast` e `target-size`.
  As checagens 2 a 4 começam como aviso (anotam em `shots/relatorio.json`) e viram falha na etapa 5, para a
  foto do "antes" existir.
  Rotas: `/`, `/entrar`, `/cadastro`, `/esqueci-minha-senha`, `/conta-bloqueada`, uma página pública de cada
  tipo, e, depois de entrar pelo formulário com o usuário do seeder: `/painel`, `/paginas/criar`, editor,
  prévia, compartilhar, checkout, `/pagamentos`, `/ajuda`, `/configuracoes/perfil`, `/configuracoes/seguranca`,
  `/configuracoes/aparencia`. Tema claro em tudo; tema escuro em 375 e 1440 no chromium.
- `database/seeders/ScreensSeeder.php` (novo): recusa rodar em produção; cria papéis, os planos do
  `Seeder003`, um cliente de teste com e-mail verificado e páginas em rascunho, pendente e ativa (uma de cada
  tipo, com fotos geradas por GD: degradê com o nome do tipo, nada de foto de pessoa), um pagamento, um chamado
  e um administrador de teste. Não entra no `DatabaseSeeder`.
- `.env.testing`: `APP_KEY` vira a chave de 32 bytes zerados (`base64:` seguido de 43 letras `A` e um `=`),
  que não é segredo de nada (D6).
- `database/seeders/Seeder002AdminUser.php`: a senha sai do código e vem de `config('app.admin_seed_password')`
  (env `ADMIN_SEED_PASSWORD`, sem padrão). Sem valor, o seeder cria o usuário só se ele não existir, com senha
  aleatória, e não regrava a de quem já existe (D1). Não repetir a senha antiga em lugar nenhum.
- `database/seeders/Seeder004DemoPages.php:79`: usar `CoupleSite::publicUrlFor()` (D7).
- `app/Livewire/CoupleSites/CoupleSite.php`: checagem de dono na primeira linha do `mount`, antes de qualquer
  escrita (D4); as quatro mensagens de erro ficam fixas, sem `getMessage()` (o log já guarda a exceção) (D5).
- `app/Livewire/Payments/Checkout.php:213`: não rebaixa para "pagamento pendente" a página que
  `isPubliclyVisible()` (D3). `resources/views/livewire/payments/checkout.blade.php:133-146` e `:169-174`: o
  campo de cupom e a linha de desconto saem da tela até o desconto ser cobrado de verdade (D2). O método e o
  `config/coupons.php` ficam.
- `docs/decisoes.md`: registrar cada escolha.

Comportamento: nenhuma tela muda de cara nesta etapa, fora o cupom que some do checkout.

Prova:

- Testes novos em `tests/Feature/RetroFriends/` (escritos antes da correção, falhando primeiro):
  abrir o editor da página de outro não altera o `content` dela; enviar o checkout de página ativa mantém o
  status `active`; a tela do checkout não tem o campo de cupom; `Seeder004` grava `public_url` igual a
  `publicUrlFor`; `Seeder002` sem env não troca a senha de administrador que já existe.
- `php artisan test --compact` sem nenhuma variável extra: todos passam (hoje: 27 de 123).
- Push da branch; `gh run watch <id> -R edsuuu/retro-friends -i 30` termina; `gh run download` traz as fotos do
  "antes"; olhar pelo menos landing, cadastro e editor em 320 e 1440 e anotar em `docs/decisoes.md` o que as
  fotos confirmam ou derrubam dos defeitos T1 a T6 e T19.

### Etapa 2 — Design system, casca e telas de entrada

Arquivos:

- `resources/css/tokens.css` (novo): os tokens da seção 4.2 em variáveis CSS, claro e escuro, mais a ponte para
  o `@theme` do Tailwind 4. `resources/css/app.css` importa e perde os tokens antigos, `.retro-input` com
  opacidade e a escala miúda. As classes `retro-*` e `font-*/text-*` antigas continuam existindo como apelidos
  dos tokens novos até a etapa 4 terminar de trocar as telas, e são apagadas na etapa 5.
- `vite.config.js`: fontes Bricolage Grotesque, Instrument Sans e DM Mono; saem Inter e Playfair Display.
- `resources/views/components/ui/*` e `form/*`: os componentes da seção 4.3.
- `resources/views/design-system.blade.php` + rota `design-system` em `routes/web.php`: página viva com
  tokens (cor com valor e contraste, tipografia, espaço, raio, sombra, movimento com botão "Repetir"),
  cada componente em todos os estados e o trecho Blade para copiar. Usa os mesmos componentes das telas, não
  cópias. Em produção, só "Administrador"; fora dela, aberta (o Playwright fotografa).
- `resources/views/layouts/app.blade.php`: sai o `overflow-hidden` do body e do `app-shell` (T1); casca do
  cliente com `client.shell`; link "Pular para o conteúdo".
- `resources/views/auth/*.blade.php` e `resources/views/livewire/auth/*.blade.php`: uma coluna com rolagem no
  celular, duas a partir de 1024 px; imagem lateral local (ilustração própria em `public/images/`), sem
  Unsplash.
- `resources/views/components/ui/sandbox-banner.blade.php`: texto escuro sobre o laranja (T21).
- Apagar as sobras sem rota (T22), depois de `grep` confirmar que nada as usa.
- `app/Providers/AdminPanelProvider.php`: cor primária do painel igual a `--stamp`.

Comportamento: toda tela já herda fonte, cor e tamanho novos pelos apelidos; entrada, cadastro, senha,
verificação e dois fatores ficam prontos; as demais ficam para as etapas 3 e 4.

Prova:

- `tests/Unit/DesignTokensTest.php` (novo): lê `resources/css/tokens.css`, calcula o contraste WCAG dos pares
  da tabela 4.2 nos dois temas e falha abaixo de 4,5:1 (texto) ou 3:1 (borda de controle).
- Teste de rota: `/design-system` responde 200 fora de produção; com ambiente de produção, 403 para "Cliente"
  e 200 para "Administrador".
- Suíte inteira verde. `composer phpstan` e `composer lint:check` verdes.
- Actions: fotos de `/design-system`, `/entrar` e `/cadastro` em 320, 375, 1440 e 1920 nos três navegadores,
  claro e escuro. Olhar as fotos: cadastro inteiro alcançável em 320; nenhum texto abaixo de 14 px; foco
  visível na foto feita com Tab (uma foto por tela com o primeiro campo focado).

### Etapa 3 — Telas públicas e área de conteúdo do admin

Arquivos:

- Migration `create_site_contents_table` (seção 4.5), `app/Models/SiteContent.php` e
  `config/site_content.php` com os textos de hoje como padrão. Leitura por um método só,
  `SiteContent::value('landing.hero.title')`: valor salvo ou, na falta, o do config; cache `rememberForever`,
  limpo ao salvar.
- `app/Filament/Pages/SiteContentPage.php` (novo; o painel já descobre `app/Filament/Pages`): formulário em
  abas (Landing, Rodapé, Textos por tipo de página). `canAccess()` exige "Administrador". Campos de texto com
  limite de tamanho; endereços validados como URL; repetidor para passos e perguntas.
- `app/Livewire/Landing.php` e `resources/views/livewire/landing.blade.php`: textos pela área de conteúdo;
  dobra com um modelo real em moldura; saem os números inventados e "MAIS ESCOLHIDO" vira o rótulo editável,
  com padrão "Recomendado" (T16).
- Rotas `modelos` e `modelos/{tipo}/{modelo}` + `resources/views/pages/templates*.blade.php` + um componente
  Livewire pequeno que monta um `CoupleSite` em memória com o texto padrão do tipo (como o `previewSite()` já
  faz) e renderiza `x-public.template-preview`. Tipo ou modelo fora de `config('public_site.templates')`: 404.
- `public/images/placeholders/*`: ilustrações próprias por tipo. `config/public_site.php` troca os 22 endereços
  do Unsplash por elas (T17). A regra de quando o apoio aparece não muda.
- `resources/views/components/public/*` e os 12 modelos em `templates/**`: tokens novos; capa com altura por
  `svh` no lugar de 680 px fixos; foto da galeria vira `<button>`; tela cheia em `ui.modal` (T10);
  `lightbox.js` respeita movimento reduzido (T11); `music-widget` com tokens, rótulo por tipo e fora do canto
  fixo no celular (T12); controles de foto visíveis em toque (T5); `share-actions` apagado junto com as 12
  chamadas (T13).
- `resources/views/pages/public-site.blade.php` e `layouts/app.blade.php`: título da aba com o título da
  página, descrição e `og:image` com a capa (T18).
- `resources/views/components/ui/footer.blade.php`: links vindos do conteúdo; sem endereço, não renderiza (T15).
- `resources/views/errors/404.blade.php`, `419.blade.php`, `500.blade.php` e `pages/account-blocked.blade.php`
  na mesma casca.

Comportamento: com a tabela vazia, landing e páginas públicas dizem o mesmo que hoje (fora os números
inventados, que saem). Administrador edita em `/admin`, salva, e a landing mostra na hora.

Prova:

- Testes: "Cliente" recebe 403 na página de conteúdo e "Administrador" 200; salvar um título muda o HTML da
  landing; tabela vazia devolve o padrão; `/modelos/couple/polaroid` 200 e `/modelos/couple/inexistente` 404;
  nenhuma view ou config contém `unsplash`; página pública traz `<title>` com o título do site; os testes que
  já existem em `LandingTest`, `PublicPagesTest` e `NavTest` continuam verdes (ajustar só asserção de texto
  que mudou de lugar, anotando qual).
- Migration: `php artisan migrate` e `migrate:rollback --step=1` em sqlite, sem erro.
- Actions: `/`, `/modelos`, as 12 demonstrações e 4 páginas públicas nas 6 larguras e 3 navegadores. Olhar as
  fotos de 320 e 1920 de cada uma: sem rolagem lateral, sem coluna estreita perdida em 1920, sem texto miúdo.

### Etapa 4 — Área do cliente e editor em telas

Arquivos:

- `routes/web.php`: `paginas/editar/{site}/{etapa?}` com `whereIn('etapa', [...])`; as demais rotas iguais.
- `app/Livewire/CoupleSites/CoupleSite.php`: propriedade `step` vinda da rota; sai o código morto do ramo de
  criação e dos obrigatórios que nunca rodavam (T8); `mount` não cria mais rascunho.
- `app/Livewire/CoupleSites/StartCoupleSite.php` + view (novo, pequeno): tela "Nova página" com tipo e título;
  o envio chama `CoupleSiteService::create()` e redireciona para `pages.edit` na etapa `modelo` (T7).
- `resources/views/livewire/couple-sites/couple-site.blade.php` vira a casca (passos, prévia, barra de ações) e
  inclui `steps/modelo.blade.php`, `capa.blade.php`, `fotos.blade.php`, `momentos.blade.php`,
  `publicar.blade.php`. Seletor de foto, confirmação e aviso de pagamento passam a usar `ui.modal`.
- Texto do limite sem plano: "Escolha um plano para ver o limite de fotos" no lugar de "ilimitadas" (T9). A
  regra de limite não muda.
- `resources/views/livewire/client/dashboard.blade.php`, `components/client/page-card.blade.php`,
  `client/shell`: painel em cartões, filtros de 44 px, barra inferior no celular.
- `preview-couple-site.blade.php`: só a barra de voltar e o aviso de prévia; o link de cada plano vai para a
  etapa `publicar`.
- `share-couple-site.blade.php`: sai o botão do Instagram; `rel="noopener"` no WhatsApp; botão "Compartilhar"
  com `navigator.share` quando o navegador tem (T14).
- `livewire/payments/checkout.blade.php`, `client/payments/index.blade.php` (lista de cartões abaixo de 768 px,
  T19), `client/tickets/*.blade.php`, `livewire/settings/*.blade.php` (trocar os `flux:` soltos pelos
  componentes do design system onde for troca direta; o campo de código de dois fatores do Flux fica).

Comportamento: as mesmas ações de hoje, cada grupo na sua tela. Nenhuma ação pública do componente muda de nome
(os testes de `ClientPagesTest` chamam por nome). Salvamento automático dos textos e fotos continua como está.

Prova:

- Testes: `GET /paginas/criar` não cria registro e o envio do formulário cria um rascunho e redireciona; cada
  uma das 5 etapas responde 200 para o dono e 404 para outro usuário; etapa desconhecida dá 404;
  `/paginas/editar/{site}` sem etapa continua abrindo; toda a `ClientPagesTest` e a `PaymentsAndWebhooksTest`
  verdes (o teste "tela de criar cria o rascunho e manda para a edição" é reescrito para o novo fluxo, e isso
  fica anotado em `docs/decisoes.md`).
- Actions: todas as rotas do cliente nas 6 larguras e 3 navegadores, mais as 5 etapas do editor. No Playwright,
  um roteiro em 375 px: entrar, criar página, passar pelas 5 etapas, abrir "Ver página" e voltar. Olhar as
  fotos do editor em 320, 768 e 1440.

### Etapa 5 — Fechamento: testes, README e revisão das telas

Arquivos:

- `tests/screens/screens.spec.ts`: rolagem lateral, erro de console, contraste e alvo de toque viram falha.
  Acrescentar: navegação só por teclado na landing e no editor (Tab chega em todo controle, foco visível), e
  uma passada com `reducedMotion: 'reduce'`.
- `resources/css/app.css`: apagar os apelidos `retro-*` e os tokens antigos que sobraram; `grep` confirma zero
  uso antes de apagar.
- `README.md`: reescrito para o projeto (o que é, como rodar, como testar, como rodar as telas no Actions, onde
  fica o design system e a área de conteúdo). `CLAUDE.md`: tirar o que não existe mais (T23) e apontar para
  `docs/`.
- `tests.yml` e `lint.yml` não mudam nesta entrega: o `package-lock.json` fica e a escolha de um gerenciador
  só vai para as pendências (T24).
- `docs/decisoes.md` completo e `docs/pendencias.md` com o que ficou de fora (seção 6).

Prova:

- `php artisan test --compact`, `composer phpstan` e `composer lint:check` verdes, com número de testes e de
  asserções citado no relatório.
- Workflow `screens` verde nos dois trabalhos. Baixar o artefato e olhar **todas** as telas em 320, 768 e 1920
  (claro) e 375 e 1440 (escuro), comparando com as fotos do "antes" da etapa 1. Cada tela ganha uma linha em
  `docs/decisoes.md`: o que foi visto e o que não deu para ver.
- Busca por `unsplash`, caminho da pasta pessoal e endereço de e-mail nos arquivos tocados: vazia. `git log origin/main..HEAD`
  sem coautor e sem menção a IA. `git status` limpo, só a branch enviada, nenhum PR aberto
  (`gh pr list -R edsuuu/retro-friends --head work/redesign` vazio).

## 6. Pendências (não entram, ficam registradas)

1. **Trocar a senha dos administradores em produção** se o seeder já rodou lá: a senha antiga é pública e está
   no histórico. Limpar o histórico pede `push --force`, proibido aqui: decisão do dono.
2. Cupom de verdade: cobrar o desconto no gateway (produto com preço menor ou cupom da AbacatePay) e só então
   devolver o campo ao checkout.
3. Página sem plano aceita qualquer quantidade de fotos; ao escolher um plano menor, o excedente fica guardado
   e some da página. Regra a definir.
4. Página publicada sem foto mostra imagem de apoio (agora ilustração, antes foto de banco). Definir se a seção
   deveria sumir.
5. Contador: meses calculados como dias ÷ 30 (`CoupleSite.php` do modelo, `monthsSinceMainDate`) e horas como
   dias × 24. Aproximação conhecida.
6. Textos legais (Privacidade, Termos): precisam ser escritos pelo dono; a área de conteúdo já aceita o endereço.
7. E-mails (`resources/views/emails/*`, `components/mail/layout.blade.php`) seguem com a cara antiga.
8. Ícones: a fonte Material Symbols inteira é baixada para usar poucas dezenas de ícones. Trocar por SVG.
9. Dois gerenciadores de pacote (npm no `tests.yml`, pnpm no projeto).
10. Rotas do cliente pedem `auth`, não `verified` (só segurança e aparência pedem). Confirmar se é de propósito.
11. `Seeder004DemoPages` cria um usuário de teste com senha fraca; conferir se já rodou em produção.
12. Não verificado: por que o `tests.yml` passa nos PRs com a `APP_KEY` inválida do `.env.testing`.
