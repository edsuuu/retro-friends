# Decisões

Registro das escolhas feitas sem pedir aprovação. Uma por bloco: opções, escolha e motivo. O plano está em
`docs/plano.md`.

## Planejamento

### 1. Onde roda a prova de tela
- Opções: Playwright neste computador; Playwright no GitHub Actions.
- Escolha: Actions, em `.github/workflows/screens.yml`, com gatilho de `push` na `work/redesign`.
- Motivo: navegador neste computador já travou a máquina. O repositório é público, então os minutos não pesam.

### 2. Segredos no workflow de telas
- Opções: usar os segredos do `tests.yml` (environment Testing); não usar segredo.
- Escolha: não usar.
- Motivo: `composer install` rodou aqui sem credencial; o `composer.lock` só tem o `livewire/flux` gratuito.
  Workflow sem segredo em repositório público não tem o que vazar.

### 3. Qualidade na branch sem PR
- Opções: abrir PR para rodar `tests.yml` e `lint.yml`; rodar `composer check` no workflow novo.
- Escolha: trabalho `check` dentro do `screens.yml`.
- Motivo: PR neste repositório é juntado sozinho e a `main` vai para produção.

### 4. Como dividir o editor
- Opções: (a) um componente Livewire por etapa, com trait em comum; (b) o mesmo componente, com a etapa vindo
  da rota e um blade por etapa.
- Escolha: (b).
- Motivo: menor mudança. As ações públicas mantêm o nome, e os 39 testes de `ClientPagesTest` que as chamam
  continuam valendo. Cara de desfazer só a URL, que é acréscimo (`/paginas/editar/{site}/{etapa?}`).

### 5. Criar página
- Opções: manter o rascunho criado ao abrir `/paginas/criar`; tela "Nova página" que cria no envio.
- Escolha: tela que cria no envio.
- Motivo: GET não deve gravar; cada visita deixava um rascunho vazio. A intenção original (trabalho salvo desde
  o começo) continua: o rascunho nasce no primeiro envio, com tipo e título.

### 6. Onde guardar o conteúdo editável
- Opções: arquivo JSON em `storage`; tabela nova; colunas em tabela existente.
- Escolha: tabela nova `site_contents` (chave única, valor JSON), com padrão no `config`.
- Motivo: é a única migration, é aditiva, e tabela vazia mantém a produção como está. Arquivo em `storage`
  depende de como o script de deploy trata a pasta, que não dá para ver daqui.

### 7. Onde fica a área de edição
- Opções: tela nova no site com papel próprio; página dentro do Filament.
- Escolha: página do Filament.
- Motivo: o painel já exige o papel "Administrador" (`User::canAccessPanel`). Nenhuma permissão nova.

### 8. Cupom do checkout
- Opções: cobrar o desconto no gateway agora; tirar o campo da tela; deixar como está.
- Escolha: tirar o campo e a linha de desconto da tela; manter o método e o `config/coupons.php`.
- Motivo: hoje a tela promete um total e o gateway cobra outro. Cobrar o desconto de verdade mexe na integração
  de pagamento e é regra de negócio: fica nas pendências.

### 9. Senha de administrador no seeder
- Opções: trocar por outra senha no código; ler de variável de ambiente.
- Escolha: variável de ambiente, sem padrão; sem ela, o seeder não regrava a senha de quem já existe.
- Motivo: repositório público. A troca da senha em produção é do dono.

### 10. `APP_KEY` do `.env.testing`
- Opções: gerar chave real e versionar; chave zerada; gerar no `setUp` dos testes.
- Escolha: chave de 32 bytes zerados.
- Motivo: a atual é inválida e derruba 96 dos 123 testes em máquina limpa. Chave zerada não protege nada e não
  é segredo; o arquivo já é versionado e só vale em teste.

### 11. Fotos de apoio
- Opções: manter os endereços do Unsplash; ilustrações próprias no repositório.
- Escolha: ilustrações próprias em `public/images/placeholders`.
- Motivo: a página pública não deve depender de terceiro (as fontes já saíram do Google por isso) e as fotos
  do Actions não podem depender de rede. A regra de quando o apoio aparece não muda.

### 12. Vitrine da landing
- Opções: manter fotos de banco com títulos e números de exemplo; renderizar os modelos reais.
- Escolha: modelos reais, em `/modelos` e na dobra da landing, marcados como exemplo.
- Motivo: "864 dias" e "48 fotos" são números inventados. O que o produto tem de verdade para mostrar são os
  12 modelos.

### 13. Flux
- Opções: tirar o Flux; manter.
- Escolha: manter a dependência; trocar pelos componentes do design system só onde é troca direta.
- Motivo: o campo de código de dois fatores e os modais de conta funcionam. Tirar a dependência não foi pedido.

### 14. Tipografia e ícones
- Escolha: Bricolage Grotesque (título), Instrument Sans (texto, já no build), DM Mono (datas e números),
  baixadas no build pelo mesmo `bunny()` de hoje. Material Symbols fica nesta entrega.
- Motivo: nenhuma dependência nova; a troca dos ícones por SVG toca todas as telas e vai para as pendências.

## Etapa 1

### 15. Como as contas de teste entram no Playwright
- Opções: senha fixa no código; senha sorteada pelo seeder.
- Escolha: sorteada, gravada com os endereços das telas em `storage/app/private/screens.json`, fora do git.
- Motivo: repositório público sem senha nenhuma, nem de teste. Os endereços do cliente são cifrados com a
  `APP_KEY`, então já precisavam vir do Laravel de qualquer jeito.

### 16. Ambiente do trabalho `screens`
- Opções: `.env.example` com `APP_ENV=local`; `APP_ENV=testing` com o `.env.testing`.
- Escolha: `testing`, com sqlite em arquivo, sessão no banco e cache em arquivo.
- Motivo: fora de `testing` o login consulta o DNS do domínio do e-mail, e `example.com` não recebe e-mail. A
  barra de depuração, ligada no `.env.example`, também sairia nas fotos. Sessão no banco, como
  em produção: sem ela o cartão "Sessões ativas" do perfil mostra só um aviso.

### 17. Quem abre `/paginas/criar`
- Escolha: a conta de administrador de teste.
- Motivo: abrir a tela grava um rascunho (T7). Na conta do cliente, cada foto encheria o painel das seguintes.

### 18. O que já reprova no Playwright
- Escolha: resposta diferente de 200 e sessão perdida reprovam desde já; rolagem lateral, console, contraste e
  alvo de toque só anotam em `shots/relatorio.json` até a etapa 5.
- Motivo: sem as duas primeiras, a foto poderia ser da tela errada e passar.

### 19. Total do checkout
- Escolha: a tela mostra o preço do plano, não o cálculo com desconto. Complementa a decisão 8.
- Motivo: é o valor que o gateway cobra. O cálculo continua na classe, sem uso na tela.

### 20. Administrador criado sem `ADMIN_SEED_PASSWORD`
- Escolha: senha aleatória, que não é mostrada; o acesso sai por "Esqueceu sua senha?".
- Motivo: mostrar no terminal deixaria a senha em log de deploy.

### 21. Mensagens de erro do editor
- Escolha: texto fixo, "Não foi possível ... Tente de novo em alguns instantes.".
- Motivo: a exceção já vai para o log; na tela ela podia mostrar caminho de disco ou consulta ao banco.

### 22. Estilo no trabalho `check`
- Escolha: `git diff --exit-code` depois do `composer check`.
- Motivo: o `composer lint` corrige o arquivo em vez de reprovar; sem isso, erro de estilo passaria calado.

### 23. Toque e tamanho de texto medidos à parte
- Escolha: além do axe, o teste anota controle menor que 44 px e texto menor que 14 px.
- Motivo: o `target-size` do axe só cobra 24 px; a regra do projeto é 44, e o axe não olha tamanho de letra.

### 24. O que as fotos do "antes" mostram
Execuções 51874869809 e 51878712519 do `screens.yml`: 440 fotos cada, nos três navegadores e seis larguras. Olhadas uma a uma:
landing, cadastro e editor em 320 e 1440, mais entrada, painel, pagamentos e retrospectiva em 320, segurança em
375, perfil em 320 e 768, e checkout, criar e painel escuro em 1440. As outras foram só medidas pelo teste, não vistas.

| Defeito | Resultado |
| --- | --- |
| T1 | Confirmado. Em 320x568 o título "Criar conta" fica cortado atrás da barra do topo, sem rolagem; na entrada some o título inteiro. |
| T2 | Confirmado. Há texto de 12 ou 13 px nas 22 telas, em todas as larguras. A landing em 320 tem 27. |
| T3 | Confirmado por conta, não pelo axe, que não acusou os campos: texto digitado em 4,43:1 e texto de exemplo em 1,69:1 (o plano dizia perto de 2:1). |
| T4 | Confirmado, com ajuste nos números: botão 40 a 42 px, filtros 31 px (o plano dizia 29), ícones do painel 40 px, modelos do editor 35 px, "Remover capítulo" 18 px. |
| T5 | Confirmado em parte. Nas fotos do editor não aparece botão de trocar foto; o código só o mostra no hover. Aparelho de toque de verdade não foi testado. |
| T6 | Confirmado, com ajuste: no celular o editor abre fechado, com um botão "Editar". Aberta, a gaveta cobre a página inteira e a área de campos fica com cerca de 250 dos 568 px. |
| T19 | Confirmado. Em 320 a tabela de pagamentos só mostra Página e Plano; o resto fica escondido na rolagem lateral. |

Achados que não estavam no plano, para as etapas 2 a 4:

- `publica-retrospective` em 320 passa da largura: 372 px no Chromium e 368 no WebKit. O endereço da música não
  quebra de linha. No Firefox quebra.
- `/configuracoes/perfil` em 768 passa da largura nos três navegadores: 851 px no Chromium, 832 nos outros. Só
  aparece com a lista de sessões preenchida, como em produção; por isso a segunda execução usa sessão no banco.
- As outras telas não têm rolagem lateral em nenhuma largura.
- "Nossa música", fixa no canto, cobre o botão "Editar" do editor no celular e o "Sair" da lateral no desktop.
  No tema escuro o texto dela fica em 1,04:1 (reforça o T12).
- `scrollbar-gutter: stable` (`resources/css/app.css:173`) reserva 15 px à direita: em 320 sobram 305 px e as
  faixas coloridas não chegam à borda.
- No painel em 320 o rótulo "PENDENTES" sai do cartão, e o título da página é cortado com reticências.
- Botão de excluir conta em `/configuracoes/perfil`: branco sobre vermelho em 3,8:1.
- Nenhum erro de console em nenhuma tela.

## Etapa 2

### 25. Tokens e apelidos
- Escolha: `resources/css/tokens.css` guarda os valores e a ponte para o Tailwind; os nomes antigos (`primary`,
  `surface-container`, `display-lg`, `retro-*`) apontam para eles em `app.css` até a etapa 5.
- Motivo: toda tela muda de cor, letra e tamanho agora, sem reescrever as que são das etapas 3 e 4.
- `text-xs` do Tailwind vale 14 px aqui: é o jeito de o piso valer também onde a classe já estava escrita.

### 26. Uma cor a mais: `--album`
- Escolha: verde-filme escuro nos dois temas, só atrás de foto. Fora da tabela 4.2 do plano.
- Motivo: a folha do álbum precisa ser escura para a moldura saltar; `--film` fica claro no tema escuro.

### 27. Campo opcional
- Escolha: o rótulo diz "(opcional)" quando o campo não é obrigatório nem travado; sai o asterisco vermelho.
- Motivo: na entrada todo campo é obrigatório, e o asterisco em todos não informa nada.

### 28. Exemplo e código na página viva
- Escolha: `design.demo` recebe o Blade em texto e o desenha com `Blade::render`; o trecho para copiar é o mesmo.
- Motivo: exemplo e código não têm como ficar diferentes. O contraste mostrado é medido no navegador.

### 29. Entrada
- Escolha: três ilustrações próprias em SVG (`public/images/album`) na moldura do design system, com a data do
  dia carimbada na primeira. No celular a folha vira uma faixa curta no topo.
- Sai o `autofocus`: no celular ele abria o teclado por cima do título. Entram os `autocomplete`, para o
  gerenciador de senhas.
- Entrar com o Google vira um botão com texto, abaixo do principal. O anterior só mostrava o texto no mouse.

### 30. Casca do cliente
- Escolha: barra embaixo até 1023 px, lateral a partir de 1024 (antes, 768). "Dashboard" vira "Páginas".
- Motivo: em 768 a lateral espremia o perfil e criava rolagem lateral. O teste do menu mudou junto.
- `--rail` e `--tabbar` dizem quanto a casca ocupa; o botão "Editar" e o da música desviam por elas.

### 31. Calha da barra de rolagem
- Escolha: `scrollbar-gutter` só na área do cliente e a partir de 1024 px.
- Motivo: ela evita o pulo da página nas janelas que travam a rolagem, e todas ficam lá. Nas outras telas só
  deixava uma faixa vazia de 15 px.

### 32. Janela
- Escolha: `<dialog>` aberto por `showModal()`. Ainda sem ligação com propriedade do Livewire.
- Motivo: as janelas que usam Livewire são trocadas na etapa 4, e é lá que essa ligação pode ser testada.

### 33. O que as fotos mostraram
- Rodada 1: o álbum da entrada escondia a data e uma legenda, sobrava uma faixa vazia à direita e o envio de
  arquivo dizia 5 MB e 2 MB na mesma caixa. Corrigido e fotografado de novo na rodada 2.
- Rodada 2: em `/design-system`, `/entrar` e `/cadastro`, nenhum texto menor que 14 px, alvo menor que 44 px,
  rolagem lateral ou falha de contraste, nas seis larguras e nos três navegadores.
- O axe acusa contraste baixo na retrospectiva pública no escuro, medindo contra branco. Na foto o fundo é
  escuro e o texto se lê; a causa da medida errada não foi achada.
- Ficam para as etapas 3 e 4: alvos de 20 a 43 px no painel, editor, prévia, checkout e chamado, e 38 a 41 px a
  mais de largura na retrospectiva pública em 320 px.

## Etapa 3: telas públicas e área de conteúdo

Migration nova, só uma: `2026_12_26_120000_create_site_contents_table`. Cria `site_contents` e não toca em tabela
existente. Tabela vazia quer dizer "use o padrão de `config/site_content.php`".

### 34. O que a tabela guarda
- Escolha: uma linha por campo, e só do que difere do padrão. Campo em branco ou igual ao padrão apaga a linha.
- Motivo: salvar o formulário sem mudar nada não congela o texto, e apagar o campo desfaz a edição.

### 35. Textos por tipo valem para páginas publicadas
- Escolha: o texto padrão de cada tipo aparece também na página que já está no ar, enquanto o cliente não escreveu
  o dele. A tela do painel avisa. A quantidade de capítulos da linha do tempo é fixa ali.
- Motivo: já era assim com o `config`. O texto do cliente fica preso à posição do capítulo; mudar a quantidade
  trocaria o texto de lugar.

### 36. Endereço salvo no painel
- Escolha: só `https://`, `http://` ou `mailto:`.
- Motivo: `javascript:` num link do rodapé rodaria no navegador de quem visita.

### 37. Suporte na conta bloqueada
- Escolha: sai do código o e-mail fixo, que era do domínio de outra marca. O botão aparece quando o endereço for
  preenchido em Conteúdo do site, aba Rodapé e contato.
- Motivo: não havia endereço certo para pôr no lugar, e inventar um mandaria o cliente para o vazio.

### 38. Privacidade e Termos
- Escolha: os rótulos ficam prontos no painel, sem endereço, e por isso não aparecem no rodapé.
- Motivo: os links apontavam para `#`. O texto legal é do dono.

### 39. Página inicial
- Escolha: a dobra mostra o modelo Polaroid de verdade, reduzido, com o link para abri-lo inteiro. Saem o número de
  dias inventado, a foto de banco e a linha "Páginas personalizadas para histórias reais".
- "MAIS ESCOLHIDO" vira selo editável, com padrão "Recomendado". Continua no plano marcado como destaque.
- "Exemplos" no menu vira "Modelos" e leva a `/modelos`. O endereço `/#exemplos` continua existindo.

### 40. Miniatura de modelo
- Escolha: a própria página, reduzida por CSS, com `inert`. Nada de foto gerada.
- Motivo: nunca fica velha quando o modelo muda. O custo é o HTML de `/modelos`, com 12 páginas dentro.

### 41. Demonstração
- Escolha: `CoupleSite::example()` monta a página em memória, com os textos padrão e as ilustrações do tipo. A
  barra no topo diz que é exemplo. Nada é gravado, e há teste para isso.

### 42. Tela cheia da galeria
- Escolha: cada foto é um botão que abre a janela do design system; setas do teclado trocam a foto. Sai o GSAP
  desta parte, e com movimento reduzido a troca é direta.

### 43. Música
- Escolha: faixa logo abaixo da capa, em todas as larguras. O rótulo muda com o tipo e é editável.
- Motivo: fixa no canto ela cobria o conteúdo no celular e brigava com o botão "Editar".
- Convite, Cápsula e Relatório não mostravam a música e continuam assim: é regra de cada modelo.

### 44. Cor de fundo do cliente
- Escolha: a página usa a paleta clara ou escura conforme o brilho da cor escolhida, e não o tema de quem visita.
- Motivo: no tema escuro, texto claro caía sobre fundo claro escolhido pelo cliente.

### 45. Cartão de link
- Escolha: título, descrição (a mensagem, até 160 letras) e a capa enviada pelo cliente. Sem capa, sem `og:image`.
- Motivo: a ilustração de apoio é SVG, e os aplicativos de conversa não mostram SVG. O endereço da capa é
  assinado e vence em 24 horas; quem busca a imagem depois disso não a encontra.

### 46. Contraste da retrospectiva (item 33)
- A causa apareceu: o modelo clássico usava branco fixo com texto do tema. Trocado por tokens.

### 47. Testes ajustados
- `LandingTest`: "Nossa história de amor" era título de um exemplo inventado da vitrine; agora confere o link do
  modelo e o selo "Recomendado".
- `PublicPagesTest`: o menu diz "Modelos" no lugar de "Exemplos".

### 48. Largura
- Escolha: as colunas dos 12 modelos seguem a largura da página (`@container`), não a da janela. No monitor largo
  o conteúdo vai de 80 para 92 rem.
- Motivo: no editor a página divide a tela com o menu e o formulário, e em 1440 o título quebrava no meio da
  palavra. Em 1920 o conteúdo sobrava estreito no meio da tela.

### 49. O que as fotos mostraram na etapa 3
- Rodada 1: as miniaturas de `/modelos` esticavam a grade (2074 px em 320) e, no Safari, a galeria passava 8 px da
  tela. Corrigido: miniatura e foto não ditam mais o tamanho da grade.
- Rodada 2: nenhuma rolagem lateral, alvo menor que 44 px, texto menor que 14 px ou falha de contraste na página
  inicial, em `/modelos`, nas 12 demonstrações e nas 4 páginas públicas. No Safari a foto ainda vazava da borda, e
  no editor o título quebrava. Corrigido e fotografado de novo.
- Rodada 3: verde, mas a foto mostrou código do Blade na linha do tempo: classe com `@` e parêntese dentro de
  `@class` confunde o compilador. Corrigido, e um teste agora procura esse vazamento nos 12 modelos. No editor em
  1024 o título ainda quebrava, porque a letra seguia a janela; agora segue a página (`cqi`).
- `/paginas/criar` respondeu 500 em visitas ao mesmo tempo: dois rascunhos disputaram o mesmo endereço
  (`couple_sites.user_id, slug`). É o rascunho criado ao abrir a tela, que sai na etapa 4 (item 5). Até lá, o teste
  dessa tela tenta de novo e o resultado aparece como "flaky".

## Etapa 4: área do cliente e editor

### 50. Uma etapa por endereço
- Escolha: `/paginas/editar/{site}/{etapa?}` com `modelo`, `capa`, `fotos`, `momentos` e `publicar`. Sem etapa abre
  `modelo`. Trocar de etapa valida e grava só os campos da tela, e vai para o endereço da outra.
- Motivo: o botão voltar do navegador funciona, o link de uma etapa pode ser aberto direto e nada se perde no caminho.

### 51. Nova página
- Escolha: `/paginas/criar` pede tipo e título. O rascunho nasce no envio, não na visita.
- O teste "tela de criar cria o rascunho e manda para a edição" descrevia o fluxo antigo (abrir já gravava). Virou
  "só cria o rascunho no envio e manda para a primeira etapa".
- Resolve também o erro 500 de visitas ao mesmo tempo, anotado no item 49.

### 52. Celular e tela larga
- Escolha: no celular a etapa ocupa a tela e a barra de baixo troca o menu por Voltar, Ver página e Continuar. "Ver
  página" mostra a página inteira e o mesmo botão volta para o formulário, na altura em que ele estava. A partir de
  1024 px o formulário fica fixo com 420 px e a página rola ao lado.
- O Salvar aparece na barra da última etapa. Nas outras, Continuar e Voltar já gravam.

### 53. Correções no salvar
- Apagar a data ou a mensagem não chegava ao banco: o valor antigo voltava ao recarregar.
- Página no ar com campo inválido gravava o valor inválido antes de mostrar o erro. Agora só rascunho é gravado assim.
- Link de música só vira botão na página pública se for `http` ou `https`.

### 54. Plano
- Escolha: os planos saíram da prévia e do editor inteiro e ficam em `publicar`. Página já paga mostra o plano como
  texto, sem opção de troca. A regra de limite não mudou: sem plano, a tela diz "Escolha um plano para ver o limite de
  fotos".

### 55. Data com o campo do navegador
- Escolha: `<input type="date">` no lugar do `flatpickr`, que saiu do projeto.
- Motivo: no celular abre o calendário do aparelho, e é uma dependência a menos.

### 56. Janelas
- Escolha: `ui.modal` ganhou `wire`, o nome da propriedade do Livewire que a abre. Escolher foto, confirmar remoção,
  aviso de pagamento, excluir página, escolher plano e excluir conta usam a mesma janela. A do código de dois fatores
  continua no Flux.

### 57. Listas em cartão
- Escolha: pagamentos e chamados são cartões em qualquer largura, e não só abaixo de 768 px.
- Motivo: são poucos itens por cliente, e uma versão só não deixa a tabela e o cartão se desencontrarem.
- Pagamento pendente mostrava "Sem expiração" antes de a página ir ao ar. Agora mostra um traço.

### 58. Compartilhar
- Escolha: saiu o botão do Instagram, que não fazia nada. O botão Compartilhar só aparece quando o navegador tem
  `navigator.share`; o WhatsApp abre com `rel="noopener"`.

### 59. O que as fotos mostraram na etapa 4
- Rodada 1: roteiro de 375 px verde nos três navegadores. As três telas de configurações passavam até 34 px da largura
  em 320, "Retrospectiva" vazava do cartão em 320, os nomes das etapas se encostavam no formulário de 420 px, o campo de
  cor vazio aparecia preto e, em 1440, a galeria do editor caía para uma coluna por 4 px. Corrigidos.
- Rodada 2: nenhuma rolagem lateral, alvo menor que 44 px, texto miúdo ou falha de contraste nas telas do cliente. O
  passo novo de envio de foto falhou por causa do ambiente `testing`, em que o Livewire troca o disco do envio. O teste
  de tela passou a usar as fotos semeadas; o envio continua coberto em `ClientPagesTest`.

## Etapa 5: fechamento

### 60. Tela com defeito reprova
- Escolha: rolagem lateral, erro de console, contraste, alvo menor que 44 px e letra menor que 14 px derrubam o teste de
  tela, nos três navegadores. O aviso que a própria página 404 escreve no console é a única exceção.
- Landing e as cinco etapas do editor são percorridas só com Tab em 375 e 1440: todo controle é alcançado, o foco aparece
  e nada o cobre. Passar por um campo sem escrever não pode gravar.
- Landing, entrar, página de casal e galeria rodam também com movimento reduzido, sem animação andando.

### 61. Apelidos do CSS
- Escolha: saíram os `retro-*` e os tokens antigos. Ficou só a ponte que o Flux e a paginação usam. `page-width`,
  `parallax` e `page-editing` são os nomes novos. `retro-google-auth` continua: é nome de mensagem no JavaScript, não
  classe.

### 62. Painel do administrador
- Escolha: 44 px e 14 px entram por `resources/views/filament/styles.blade.php`, no gancho `HEAD_END`.
- Motivo: um tema próprio do Filament resolveria mais, mas pede outra compilação. Está em `pendencias.md`.

### 63. O que o teclado mostrou
- Passar por um texto da página no editor gravava sem ninguém ter mudado nada. Agora só grava se o texto mudou.
- A barra de baixo cobria o campo com foco no celular, e o campo de data ficava sem contorno no Safari. Corrigidos.
- O WebKit não para no campo de cor nem com `tabindex`. Entrou o botão Escolher cor, que abre a mesma paleta.

### 64. Contador de pessoas
- Escolha: o número de pessoas só aparece com dois nomes ou mais.
- Motivo: sem nome, ou com "Ana e Bia" escrito sem vírgula, uma página de casal dizia "1 pessoa". Vale também para as
  páginas que já estão no ar.

### 65. Arquivos dos agentes
- Escolha: `CLAUDE.md` e `.claude/` não foram alterados. As correções exatas estão em `pendencias.md`.
- Motivo: são as instruções que orientam os próprios agentes, e quem muda é o dono.

### 66. Revisão final das telas
Fotos do Chromium em 320, 768 e 1920 no claro e 375 e 1440 no escuro, comparadas com as de antes do redesenho (execução
51878712519) onde a tela já existia. A revisão completa foi na execução 51911405035. Na 51914535821, a final e verde, as
fotos foram comparadas arquivo a arquivo: as iguais valem pela primeira olhada, e as que mudaram foram reabertas em parte
das larguras. Firefox e WebKit passaram pelas mesmas verificações, mas as fotos deles não foram olhadas uma a uma.

- Landing: título grande e exemplo real logo no começo. Em 768 a foto do exemplo saía cortada embaixo; corrigido.
- Modelos: em 768 sobrava um cartão sozinho por tipo; agora são três colunas.
- Entrar, cadastro, recuperar senha e conta bloqueada: formulário inteiro no celular e álbum ao lado na tela larga. Antes
  a recuperação de senha era uma coluna estreita no vazio.
- Página 404: mesma casca, com volta para o início.
- Design system: todas as peças nos dois temas. Página longa, olhada em miniatura.
- Modelos de casal (Clássico, Editorial, Polaroid): capas diferentes de verdade. O Polaroid dizia "1 pessoa"; corrigido.
- Modelos de amizade (Clássico, Mural, Fita): a fita de fotos rola só dentro dela. O Mural dizia "1 pessoa"; corrigido.
- Modelos de aniversário (Clássico, Confete, Convite): sem defeito.
- Modelos de retrospectiva (Clássico, Relatório, Cápsula): os dois primeiros diziam "1 pessoa"; corrigido.
- Páginas públicas dos quatro tipos: título legível sobre a foto e música em faixa própria. Antes o cartão da música
  cobria a página e o título ficava em cima do centro da foto. As fotos são de teste, não de gente.
- Painel: cartões com ações de 44 px. O cumprimento dizia "Cliente de"; corrigido.
- Nova página: escolha do tipo com ilustração. Antes caía direto no editor.
- Editor, cinco etapas: formulário no celular e prévia ao lado em tela larga. A barra no meio das fotos compridas é a
  barra fixa, que na tela fica embaixo.
- Prévia: aviso e botão Voltar numa linha só, e a página inteira embaixo.
- Checkout: resumo e total visíveis. "Checkout seguro" quebrava em duas linhas no celular; agora fica só o cadeado, com o
  texto para o leitor de tela.
- Compartilhar: link e QR Code antes do resto. O botão Compartilhar do aparelho não aparece no navegador de teste.
- Pagamentos, ajuda e chamado: cartões no lugar da tabela que escondia colunas no celular.
- Perfil, segurança e aparência: em 768 o cartão deixou de ser uma tira. "Email" virou "E-mail".
- Conteúdo do site, no painel do administrador: legível e com toque de 44 px. As outras telas do Filament não foram
  fotografadas.
- Janelas, galeria aberta, foco no primeiro campo e roteiro de 375 px: sem defeito.

Sem foto: criar a senha nova pelo link do e-mail, páginas 419 e 500, e os e-mails.

## Correções da revisão

### 67. Campo vazio apaga no banco
- Escolha: `CoupleSiteService::update` grava `music_url` sempre, como já fazia com data e mensagem.
- Motivo: só o editor chama esse método, e ele manda os três. Vale para rascunho e para página no ar.

### 68. Código de dois fatores em toda entrada
- Opções: pedir o código só na entrada por senha; pedir em toda entrada.
- Escolha: em toda entrada, inclusive com o Google. A sessão só abre depois do código.
- Motivo: a tela de Segurança promete o código a quem liga a proteção, sem exceção. Quem não ligou não nota diferença.
- Senha e código aceitam cinco tentativas por minuto: a senha por e-mail e IP, o código por conta.

### 69. Entrada do administrador
- Opções: configurar outro código de dois fatores dentro do Filament; usar a entrada do site.
- Escolha: `/admin/login` leva para `/entrar`, e depois de entrar a pessoa volta para `/admin`.
- Motivo: uma entrada só, com a mesma regra. A permissão para abrir o painel não mudou.

### 70. Plano de página no ar
- Escolha: o servidor recusa a troca de plano pelo editor em página no ar, como a tela já escondia.

### 71. Tela do código de dois fatores
- Fotografada pela primeira vez. As casas do código tinham 32 x 40 px e borda apagada; agora têm 48 px de altura e pelo
  menos 44 de largura na tela de entrada. Na janela de ligar a proteção, em 320 px, a largura fica menor.
- Os avisos de código inválido e os textos da janela saíam em inglês. Faltavam em `lang/pt_BR.json`.

## Pendências técnicas

### 72. Pagamento que não vingou
- Escolha: expirado ou cancelado só derruba a página sem outro pagamento aprovado ainda no prazo do plano dele. O prazo
  é contado do pagamento, não lido da página, porque o da página pode ser justamente o do pagamento cancelado.
- Reembolso não mudou: continua derrubando sempre. O caso de dois pagamentos aprovados está em `pendencias.md`.

### 73. Janelas de detalhe do painel
- Opções: tema próprio do Filament, com outra compilação; poucas classes em `filament/styles.blade.php`.
- Escolha: as classes `detail-*`, com as cores que o Filament já põe na página, no claro e no escuro.
- Motivo: são quatro janelas. O tema próprio volta a valer a pena se o painel ganhar telas próprias.

### 74. E-mails
- Escolha: as cores do tema claro escritas por extenso no layout, a data carimbada no topo e o botão com o filete do
  carimbo. Letra de 14 px ou mais. A largura agora acompanha o celular; antes era fixa em 600 px.
- O e-mail de senha nova saía com o visual do Laravel. Agora usa o mesmo layout.

### 75. Ícones
- Escolha: `ui.icon` aponta para `public/images/icons.svg`, com os mesmos desenhos do Material Symbols (Apache 2.0).
- Motivo: o navegador guarda um arquivo pequeno só, e o HTML não repete o desenho. `IconsTest` reprova ícone que falta
  ou que sobra.

### 76. Gerenciador de pacote
- Escolha: pnpm em tudo, inclusive em `tests/screens`. O `lint.yml` não instala mais pacote de Node: Pint e Rector não
  usam.
- O `screens.yml` roda em toda branch `work/`.

### 77. Por que o `tests.yml` passava
- A `APP_KEY` do `.env.testing` era válida quando o `tests.yml` rodou. Ela ficou inválida depois.
- Conferido aqui com a suíte: com a chave quebrada, 136 dos 181 testes falham com o erro de tamanho da chave, com ou sem
  `.env`.

### 78. Arquivos dos agentes
- Escolha: `CLAUDE.md` e `.claude/` continuam como estavam, pelo motivo do item 65.

## Página do projeto

### 79. Onde mora e como sai
- Escolha: HTML, CSS e JavaScript puros em `page/`, publicados por `pages.yml` só quando `page/**` muda na `main`.
- O `page.yml` testa a página nos três navegadores, servida em `/retro-friends/`, o mesmo subcaminho do GitHub Pages.
- O `screens.yml` ignora `page/**`: uma mudança de texto da página não custa os 17 minutos das telas.

### 80. Cara da página
- Escolha: as fontes e as cores de `tokens.css`, com o âmbar `--date` como chão da primeira dobra e do rodapé. O
  vermelho `--stamp` só aparece no carimbo e nunca sobre o âmbar, onde dá 2,94:1.
- Só o tema claro: o âmbar é a identidade e as imagens são do tema claro do produto.
- A primeira dobra tem as palavras em cima e a imagem na largura toda embaixo. Em duas colunas, "retrospectiva" não
  cabia ao lado da imagem no tamanho pedido.
- Sem `:has()` as doze imagens aparecem em sequência. Sem JavaScript somem só o cálculo da data e as entradas animadas.

### 81. Imagens da página
- `tests/screens/page-shots.spec.ts` roda depois das outras fotos, troca os degradês semeados pelas ilustrações do
  produto e grava em `shots/pagina`. As imagens de `page/media` saem dali, convertidas para WebP com `cwebp`.
- No celular cada modelo é cortado onde o título dele aparece; o teste fotografa os 12 em 375 e em 1440 px.
- `editor-partes-390.webp` é a coluna do formulário recortada da foto de `editor-momentos` em 1440 px.
- O mosaico usa recortes das fotos da execução 51976300102, a mesma dos números da página.

### 82. O que a página não diz
- Não aponta para endereço no ar: o nome citado em `DEPLOY.md` não resolvia em 26/12/2026.
- Os limites trazem link para este arquivo.
- A página conta o que o código faz hoje: o prazo vencido fecha o link, mas não grava o estado Expirado. Quando isso
  for corrigido no produto, o texto muda junto. O limite do preço mudou com o item 84.

### 83. Segredo do webhook de pagamento
- Escolha: `ABACATEPAY_WEBHOOK_SECRET` é obrigatória em todo ambiente. A rota responde sempre o mesmo 401, e a falta da
  variável aparece só no log `payments`.
- Motivo: quem opera o site descobre a causa no log, e a resposta não fala da configuração do servidor.

### 84. Preço alterado no painel
- Opções: devolver o `PlanObserver`, que valia para qualquer gravação; sincronizar só na edição do painel.
- Escolha: editar nome ou preço no painel marca o plano como Sincronizando na mesma gravação e chama a sincronização do
  botão Re-sincronizar. Os outros campos não vão para a AbacatePay e não disparam nada.
- A documentação da AbacatePay diz que o preço não muda depois que o produto é criado, e a referência da API não traz
  rota de edição. Por isso a sincronização cria outro produto e o plano passa a apontar para ele.
- Motivo: o seeder grava planos com id de produto que já existe, e gravar por ele não pode criar produto novo.
- Se a AbacatePay recusar, o plano fica como Falhou, o botão aparece e a venda para, como explica o item 85.
- Plano criado no painel continua nascendo pendente, sem produto, até alguém clicar em Re-sincronizar.

### 85. Venda parada enquanto o preço não é aceito
- Decisão do dono: plano com preço recusado não é vendido até a AbacatePay aceitar.
- Opções: vender só o plano Sincronizado; parar só nos estados em que a tela e a cobrança podem discordar.
- Escolha: ficam fora de venda os planos Falhou, Sincronizando e os sem produto na AbacatePay, que já não geravam
  cobrança. Pendente com produto continua à venda, porque é assim que o seeder grava os três planos.
- "Sincronizando" é um valor novo da coluna que já existia, sem migration. Se a sincronização morrer no meio, o plano
  continua fora de venda e o botão Re-sincronizar resolve.
- Vale para a edição de nome também: o estado Falhou não diz qual dos dois foi recusado.
- `PaymentService` relê o plano antes de cobrar e compara o preço com o que a tela mostrou. Se mudou, a tela mostra os
  dois valores e só o envio seguinte cobra.
- Se o nome ou o preço mudar de novo durante a sincronização, o produto criado não é usado e o plano fica como Falhou,
  a não ser que a mudança mais nova já tenha sido aceita: aí continua Sincronizado.
- Dois administradores podem editar quase juntos. Por isso o estado é gravado por `UPDATE` no banco, com a condição na
  própria gravação, e não pelo que o plano carregado lembra: preço novo sempre grava Sincronizando, e Sincronizado só
  entra se o nome e o preço ainda forem os enviados.
- O plano fora de venda continua na página inicial e no editor. O aviso aparece no checkout, e "Fora de venda" aparece
  embaixo do nome do plano no painel.

### 86. Exclusão do produto antigo na AbacatePay
- A documentação pede `POST /products/delete` com o `id` na query. O código chamava `DELETE /products/{id}`, que não
  existe na referência, e uma resposta de erro da API não deixava rastro nenhum.
- Escolha: rota corrigida e resposta de erro registrada no log `daily`. O plano continua Sincronizado, porque já aponta
  para o produto novo.
- O corpo vai como `{}`, igual ao dos clientes oficiais em Ruby e MCP. A referência não pede corpo nenhum.
