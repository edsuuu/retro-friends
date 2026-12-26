# Retro Friends

Site em que a pessoa monta uma página com fotos, datas e textos de um casal, uma amizade, um aniversário ou uma
retrospectiva, paga uma vez e compartilha o link ou o QR Code.

Página do projeto: https://edsuuu.github.io/retro-friends/

- **Modelos:** 12, três por tipo de página, abertos em `/modelos`.
- **Editor:** cinco telas (modelo, capa, fotos, momentos e publicar), com a página de verdade ao lado.
- **Pagamento:** AbacatePay. A página vai ao ar quando o aviso de pagamento chega.
- **Painel:** `/admin`, para quem tem o papel "Administrador".

PHP 8.4, Laravel 13, Livewire 4, Filament 5, Tailwind CSS 4 e Vite 8.

## Instalar e rodar

Precisa de PHP 8.4 com `gd`, Composer, Node 22, pnpm e MySQL (ou SQLite).

```bash
composer setup               # dependências, .env, chave e build
php artisan migrate --seed   # tabelas, papéis, planos, administradores e páginas de demonstração
composer dev                 # servidor, fila, logs e Vite
```

Antes do `migrate`, ajuste o banco no `.env`. Para SQLite, use `DB_CONNECTION=sqlite` e
`DB_DATABASE` com o caminho completo do arquivo.

`ADMIN_SEED_PASSWORD` é a senha dos administradores criados pelo seeder. Preenchida, ela é gravada a cada
execução. Vazia, quem já existe continua com a senha que tem, e quem falta nasce com uma senha aleatória que
ninguém vê: o primeiro acesso sai por "Esqueceu sua senha?".

As outras variáveis estão em `.env.example`. Sem `ABACATEPAY_*` não há cobrança, e sem `GOOGLE_*` não há entrada
com o Google.

`ABACATEPAY_WEBHOOK_SECRET` é obrigatória para receber pagamentos. Use o mesmo segredo cadastrado no webhook da
AbacatePay. Sem ela, o aviso de pagamento é recusado, a página não vai ao ar e o motivo fica em
`storage/logs/payments-<data>.log`.

## Mudar os textos do site

Em `/admin`, menu **Conteúdo do site**: textos da página inicial, rodapé, endereço do suporte e os textos prontos de
cada tipo de página. O que for salvo aparece na hora, e campo em branco volta ao padrão de
`config/site_content.php`. Nome, preço e benefícios dos planos ficam no menu **Planos**.

## Design system

`/design-system` mostra as cores com o contraste medido, a tipografia, os espaços, o movimento e cada componente com
o trecho Blade para copiar. Fora da produção fica aberto; em produção, só para Administrador.

- `resources/css/tokens.css`: os valores, no tema claro e no escuro.
- `resources/css/app.css`: as classes dos componentes.
- `resources/views/components/ui` e `components/form`: os componentes Blade.

## Testes

```bash
php artisan test       # Pest, com SQLite em memória
composer phpstan       # análise estática, nível máximo (10)
composer lint:check    # estilo e Rector, sem alterar arquivo
composer check         # os três; aqui o lint corrige os arquivos
```

### Testes de tela

O Playwright roda no GitHub Actions, em `.github/workflows/screens.yml`: Chromium, Firefox e WebKit, de 320 a
1920 px, nos temas claro e escuro. Reprovam a tela:

- rolagem lateral e erro no console;
- contraste abaixo do AA, controle menor que 44 px e texto menor que 14 px;
- controle que o Tab não alcança, foco sem contorno ou coberto, na página inicial e no editor;
- animação com movimento reduzido ligado.

O workflow roda a cada push em branch `work/`, menos quando só `docs/` ou a página do projeto mudou. Para acompanhar e baixar as
fotos:

```bash
gh run list --workflow screens.yml
gh run watch <id>
gh run download <id> --name telas --dir telas
```

As fotos vêm em `telas/<navegador>/<largura>/<tela>.jpg`, e `telas/relatorio.json` lista o que falhou. Os testes
ficam em `tests/screens`, e o banco deles vem do `ScreensSeeder`.

A página do projeto fica em `page/` e tem o teste dela, `page.yml`, com as fotos no artefato `page`.

## Documentação

- [docs/pendencias.md](docs/pendencias.md): o que falta e o que depende de decisão.
- [docs/decisoes.md](docs/decisoes.md): cada escolha e o motivo.
- [docs/plano.md](docs/plano.md): o plano do redesenho.
- [DEPLOY.md](DEPLOY.md): o servidor e o deploy. Todo push na `main` vai para produção.
