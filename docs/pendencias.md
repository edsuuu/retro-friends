# Pendências

O que ficou de fora do redesenho, em ordem de urgência. Tudo aqui depende do dono ou mexe em regra de negócio.

## Segurança

1. **Trocar a senha dos administradores em produção**, se o seeder já rodou lá. A senha antiga saiu do código, mas
   continua no histórico público. Apagar do histórico pede `push --force`.
2. Há outros itens de segurança. Os detalhes foram entregues ao dono fora daqui, porque o repositório é público.
   Resolver antes de ir para a main.

## Antes de ir para a main

3. Preencher o endereço do suporte em Conteúdo do site, aba Rodapé e contato. Sem ele, o botão da tela de conta
   bloqueada não aparece.
4. Escrever Privacidade e Termos e informar os endereços na mesma aba. Até lá os links não aparecem no rodapé.
5. Olhar `/design-system` e as páginas públicas: as páginas que já estão no ar mudam de cara junto.

## Regras de negócio a decidir

6. Cupom: cobrar o desconto no gateway e só então devolver o campo ao checkout. `applyCoupon` e `config/coupons.php`
   continuam no código, sem uso na tela.
7. Pagamento expirado ou cancelado expira a página mesmo que outro pagamento já a tenha publicado
   (`PaymentWebhookService`, por leitura).
8. Página sem plano aceita qualquer quantidade de fotos; ao escolher um plano menor, o excedente fica guardado e some
   da página.
9. Página publicada sem foto mostra ilustração de apoio. Definir se a seção deveria sumir.
10. Em página no ar, trocar de etapa no editor publica na hora o que foi alterado.
11. Contador: meses são dias ÷ 30 e horas são dias × 24. Aproximação conhecida.
12. Convite, Cápsula e Relatório não mostram a música escolhida pelo cliente.

## Técnico

13. As janelas de detalhe do painel (conversa do chamado, acessos, avisos de pagamento) usam classes do Tailwind que o
    CSS do Filament não traz, então saem sem estilo (`resources/views/filament`). Pede um tema próprio do Filament.
14. A capa no cartão de link usa endereço assinado que vence em 24 horas. Página sem capa própria sai sem imagem.
15. Os e-mails (`resources/views/emails`, `components/mail/layout.blade.php`) seguem com a cara antiga.
16. A fonte Material Symbols inteira é baixada para usar poucas dezenas de ícones. Trocar por SVG.
17. Dois gerenciadores de pacote: npm no `tests.yml`, pnpm no projeto.
18. Sem explicação: por que o `tests.yml` passava nos PRs com a `APP_KEY` inválida que estava no `.env.testing`.

## Arquivos de instrução dos agentes

`CLAUDE.md` e `.claude/` orientam os agentes de código, então a mudança fica para o dono aplicar:

- `CLAUDE.md`, Enums: tirar `PlanType` e pôr `CoupleSiteType` (Couple, Friendship, Birthday, Retrospective) e
  `TicketStatus`.
- `CLAUDE.md`, Models: `CoupleSite` não tem `theme_id`; `Plan` não tem `type`. Falta `SiteContent`, os textos editados no
  painel.
- `CLAUDE.md`, Admin Panel: tirar `ThemeResource` e citar a página `SiteContentPage`.
- `CLAUDE.md`: apontar para `docs/decisoes.md`, `docs/pendencias.md` e `/design-system`.
- `.claude/agents/*.md`: os três arquivos trazem o caminho de uma pasta pessoal. Trocar por `~/.claude/`.

## Não testado

- Envio de foto pelo navegador, de ponta a ponta. O lado do servidor está coberto em `ClientPagesTest`.
- Botão Compartilhar, que só aparece com `navigator.share`.
- Volta de verdade do Google. O teste simula a resposta dele em `GoogleAuthTest`.
- Aparelho de verdade. Os testes usam os navegadores do Playwright.
- Fotos da senha nova pelo link do e-mail, das páginas 419 e 500 e das outras telas do
  Filament.
