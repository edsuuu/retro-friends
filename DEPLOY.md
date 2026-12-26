# Deploy — retro.unkvoid.com

Documentação da infraestrutura e do fluxo de deploy do Retro Friends em produção.

O repositório é público: o que está entre `<` e `>` é marcador, e o valor de verdade fica só com o dono.

## Visão geral

| Item | Valor |
|---|---|
| URL | https://retro.unkvoid.com |
| Servidor | VPS com Ubuntu, `<IP_DO_SERVIDOR>`, usuário `<USUARIO>` |
| Stack | Nginx + PHP 8.4 FPM + MySQL local + Laravel (Livewire/Flux) + pnpm/Vite |
| HTTPS | Let's Encrypt via certbot (renovação automática) |

## Estrutura na VPS

```
<PASTA_DO_PROJETO>/
├── current -> releases/<timestamp>   # symlink da release ativa (deploy atômico)
├── releases/                         # últimas 3 releases (rollback = reapontar o symlink)
└── shared/
    ├── .env                          # env de produção (chmod 600) — sobrevive entre releases
    └── storage/                      # storage compartilhado entre releases
```

## Deploy automático (CI/CD)

Todo **push na `main`** dispara o workflow [`deploy.yml`](.github/workflows/deploy.yml):

1. O job roda no runner self-hosted da VPS (labels `self-hosted, Linux, X64, retro-main`,
   serviço systemd `actions.runner.edsuuu-retro-friends.retro`, instalado em `<PASTA_DO_RUNNER>`).
2. O runner executa `<PASTA_DE_SCRIPTS>/deploy-retro.sh`, que:
   - clona a `main` via deploy key read-only (`<CHAVE_DE_DEPLOY>`);
   - linka `storage` e `.env` do `shared/`;
   - roda `composer install --no-dev`, `pnpm install --frozen-lockfile && pnpm run build`;
   - roda `php8.4 artisan migrate --force` e `artisan optimize`;
   - troca o symlink `current` para a release nova e recarrega o php8.4-fpm;
   - mantém só as 3 releases mais recentes.

Também dá pra disparar manualmente na aba Actions ("Run workflow", evento `workflow_dispatch`).

Os workflows `linter` e `tests` rodam em paralelo nos runners do GitHub — o deploy **não espera por eles**
(se quiser deploy só com testes verdes, adicione `needs`/`workflow_run` no `deploy.yml`).

## Deploy manual (na VPS)

```bash
ssh <USUARIO>@<IP_DO_SERVIDOR>
bash <PASTA_DE_SCRIPTS>/deploy-retro.sh
```

O script também aceita `SOURCE_DIR=/caminho/do/codigo` para deployar código já baixado (usado em CI com checkout, se um dia precisar).

## Rollback

```bash
ssh <USUARIO>@<IP_DO_SERVIDOR>
ls <PASTA_DO_PROJETO>/releases/                       # escolha a release anterior
ln -sfn <PASTA_DO_PROJETO>/releases/<timestamp> <PASTA_DO_PROJETO>/current
sudo systemctl reload php8.4-fpm
```

Atenção: migrations não são revertidas automaticamente — se a release nova migrou o banco, avalie antes.

## Banco de dados

- MySQL local na VPS, banco `<BANCO>`, usuário `<USUARIO_DO_BANCO>`.
- Senha: em `<ARQUIVO_DA_SENHA>`, que só o root lê, e no `shared/.env`.

## Env e pendências

O `shared/.env` está com `APP_ENV=production`, `APP_DEBUG=false`, sessão/cache/fila no banco e mail em `log`.

Pendentes de configuração (vazios de propósito):

- `ABACATEPAY_*` — pagamentos não funcionam até preencher.
- `GOOGLE_CLIENT_ID/SECRET` — login social desabilitado até preencher.
- `MAIL_*` — e-mails hoje caem no log; configurar SMTP real quando for ativar.

Depois de editar o `shared/.env`, aplique com um novo deploy **ou** direto na release ativa:

```bash
ssh <USUARIO>@<IP_DO_SERVIDOR>
cd <PASTA_DO_PROJETO>/current && /usr/bin/php8.4 artisan optimize
```

## Logs e troubleshooting

```bash
ssh <USUARIO>@<IP_DO_SERVIDOR>
tail -f <PASTA_DO_PROJETO>/shared/storage/logs/laravel.log   # app
sudo tail -f /var/log/nginx/error.log                             # nginx
journalctl -u actions.runner.edsuuu-retro-friends.retro -f        # runner do Actions
ls -t <PASTA_DO_RUNNER>/_diag/ | head                        # logs detalhados por job
```

- Runner offline? `sudo systemctl restart actions.runner.edsuuu-retro-friends.retro`
- Deploy quebrou no meio? O `current` só troca no fim — o site continua na release anterior. Corrija e rode de novo.
