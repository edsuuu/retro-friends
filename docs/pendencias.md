# Pendências

O que ficou de fora do redesenho, em ordem de urgência. Tudo aqui depende do dono ou mexe em regra de negócio.

## Segurança

1. **Trocar a senha dos administradores em produção**, se o seeder já rodou lá.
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
7. Reembolso tira a página do ar mesmo com outro pagamento aprovado valendo, como no cliente que pagou duas vezes e
   recebeu uma de volta. E, quando a contestação de um pagamento deixa a página no ar por causa de outro, ela continua
   com o plano e o prazo do último aprovado (`PaymentWebhookService`).
8. Página sem plano aceita qualquer quantidade de fotos; ao escolher um plano menor, o excedente fica guardado e some
   da página.
9. Página publicada sem foto mostra ilustração de apoio. Definir se a seção deveria sumir.
10. Em página no ar, trocar de etapa no editor publica na hora o que foi alterado.
11. Contador: meses são dias ÷ 30 e horas são dias × 24. Aproximação conhecida.
12. Convite, Cápsula e Relatório não mostram a música escolhida pelo cliente.

## Técnico

13. A capa no cartão de link usa endereço assinado que vence em 24 horas. Página sem capa própria sai sem imagem.
14. `public/favicon.svg` e `public/apple-touch-icon.png` ainda são o logotipo do Laravel. Falta uma marca própria.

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
- Fotos da senha nova pelo link do e-mail, das páginas 419 e 500 e das outras telas do Filament. As janelas de detalhe
  do painel já são fotografadas.
- E-mails em programa de e-mail de verdade (Gmail, Outlook, Mail). As fotos são deles abertos no navegador.
- `tests.yml` e `lint.yml` depois da troca para pnpm: só rodam em PR. Os mesmos passos rodam no `check` do `screens.yml`.
