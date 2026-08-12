# Deploy — retro.unkvoid.com

Documentação da infraestrutura e do fluxo de deploy do Retro Friends em produção.

## Visão geral

| Item | Valor |
|---|---|
| URL | https://retro.unkvoid.com |
| Servidor | VPS Contabo `144.126.133.10` (alias `ssh vps`), Ubuntu, user `ubuntu` |
| Stack | Nginx + PHP 8.4 FPM + MySQL local + Laravel (Livewire/Flux) + pnpm/Vite |
| HTTPS | Let's Encrypt via certbot (renovação automática) |
| Vizinho no mesmo servidor | tarkas.unkvoid.com (infra independente: outro server block, outro runner, outro banco) |

## Estrutura na VPS

```
/var/www/projects/retro/
├── current -> releases/<timestamp>   # symlink da release ativa (deploy atômico)
├── releases/                         # últimas 3 releases (rollback = reapontar o symlink)
└── shared/
    ├── .env                          # env de produção (chmod 600) — sobrevive entre releases
    └── storage/                      # storage compartilhado entre releases
```

`~/projects` na VPS é symlink para `/var/www/projects`.

## Deploy automático (CI/CD)

Todo **push na `main`** dispara o workflow [`deploy.yml`](.github/workflows/deploy.yml):

1. O job roda no runner self-hosted da VPS (labels `self-hosted, Linux, X64, retro-main`,
   serviço systemd `actions.runner.edsuuu-retro-friends.retro`, instalado em `~/actions-runner-retro`).
2. O runner executa `/home/ubuntu/scripts/deploy-retro.sh`, que:
   - clona a `main` via deploy key read-only (`~/.ssh/id_ed25519_retro`, alias `github-retro` no `~/.ssh/config` da VPS);
   - linka `storage` e `.env` do `shared/`;
   - roda `composer install --no-dev`, `pnpm install --frozen-lockfile && pnpm run build`;
   - roda `php8.4 artisan migrate --force` e `artisan optimize`;
   - troca o symlink `current` para a release nova e recarrega o php8.4-fpm;
   - mantém só as 3 releases mais recentes.

Também dá pra disparar manualmente na aba Actions ("Run workflow", evento `workflow_dispatch`).

Os workflows `linter` e `tests` rodam em paralelo nos runners do GitHub — o deploy **não espera por eles**
(mesmo padrão do tarkas; se quiser deploy só com testes verdes, adicione `needs`/`workflow_run` no `deploy.yml`).

## Deploy manual (na VPS)

```bash
ssh vps
bash ~/scripts/deploy-retro.sh
```

O script também aceita `SOURCE_DIR=/caminho/do/codigo` para deployar código já baixado (usado em CI com checkout, se um dia precisar).

## Rollback

```bash
ssh vps
ls /var/www/projects/retro/releases/                       # escolha a release anterior
ln -sfn /var/www/projects/retro/releases/<timestamp> /var/www/projects/retro/current
sudo systemctl reload php8.4-fpm
```

Atenção: migrations não são revertidas automaticamente — se a release nova migrou o banco, avalie antes.

## Banco de dados

- MySQL local na VPS, database `retro_friends`, usuário `retro@localhost`.
- Senha: `/root/.retro_db_pw` (root-only) e no `shared/.env`.

## Env e pendências

O `shared/.env` está com `APP_ENV=production`, `APP_DEBUG=false`, sessão/cache/fila no banco e mail em `log`.

Pendentes de configuração (vazios de propósito):

- `ABACATEPAY_*` — pagamentos não funcionam até preencher.
- `GOOGLE_CLIENT_ID/SECRET` — login social desabilitado até preencher.
- `MAIL_*` — e-mails hoje caem no log; configurar SMTP real quando for ativar.

Depois de editar o `shared/.env`, aplique com um novo deploy **ou** direto na release ativa:

```bash
ssh vps
cd /var/www/projects/retro/current && /usr/bin/php8.4 artisan optimize
```

## Logs e troubleshooting

```bash
ssh vps
tail -f /var/www/projects/retro/shared/storage/logs/laravel.log   # app
sudo tail -f /var/log/nginx/error.log                             # nginx
journalctl -u actions.runner.edsuuu-retro-friends.retro -f        # runner do Actions
ls -t ~/actions-runner-retro/_diag/ | head                        # logs detalhados por job
```

- Runner offline? `sudo systemctl restart actions.runner.edsuuu-retro-friends.retro`
- Deploy quebrou no meio? O `current` só troca no fim — o site continua na release anterior. Corrija e rode de novo.
