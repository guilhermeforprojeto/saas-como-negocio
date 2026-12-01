# 4. Planos, limites e cobrança

## Planos no código

Tudo em `config/planos.php` (exemplo pronto): nome, preço, **recursos** (o que o plano libera) e **limites** (quantos usuários, registros…).

- Rota de recurso pago: `->middleware('plano:relatorios')`.
- Limite: conferir antes de criar (`if ($tenant->usuarios()->count() >= $limite) …`) e mostrar "faça upgrade", nunca um erro seco.
- Mudar de plano é mudar `tenants.plano`; nada de `if ($plano === 'pro')` espalhado.

## Ciclo de vida

```
trial ──pagou──► ativa ──venceu e não pagou──► inadimplente ──fim da carência──► suspensa
  │                ▲                                │ pagou                         │
  │                └────────────────────────────────┘                               │
  └──fim do trial sem pagar──► grátis ou suspensa        cancelou ──► cancelada ──► quarentena (60 dias) ──► expurgada
```

| Estado | Acesso |
| --- | --- |
| `trial`, `ativa` | Completo, conforme o plano |
| `inadimplente` | Completo + aviso fixo, até `carencia_ate` (padrão 7 dias) |
| `suspensa` | Só a tela de assinatura e a exportação |
| `cancelada` / `quarentena` | Leitura e exportação; nada novo entra |
| `expurgada` | Nenhum |

**O acesso muda pelo estado salvo no banco, atualizado pelo webhook.** Nunca libere pelo "voltar do checkout" no navegador: qualquer pessoa abre essa URL.

## Provedores

| Provedor | Bom para | Webhook: como validar (docs oficiais) |
| --- | --- | --- |
| **Asaas** | Pix, boleto e cartão com assinatura recorrente; muito usado por SaaS brasileiro | Você escolhe um token (32–255 caracteres) ao criar o webhook; o Asaas manda no header `asaas-access-token`. Não há assinatura HMAC: compare em tempo constante (`hash_equals`). O token aparece só na criação: guarde no `.env` |
| **Mercado Pago** | Pix e cartão; assinaturas via "Planos e assinaturas" | Header `x-signature` (`ts=…,v1=…`) validado com a assinatura secreta do app + `x-request-id` + `data.id`. Os SDKs têm validador |
| **Stripe** | Cartão internacional; Laravel Cashier pronto | Header `Stripe-Signature` com o segredo do endpoint (o Cashier valida) |

Exemplo completo do Asaas: `exemplos/laravel/app/Http/Controllers/Webhooks/AsaasWebhookController.php`. Ele:

1. Recusa sem token configurado (falha fechada) e compara com `hash_equals`.
2. Grava o evento em `webhook_eventos` com índice único `(provedor, evento_id)`: evento repetido responde 200 sem processar de novo.
3. Muda o estado: `PAYMENT_CONFIRMED`/`PAYMENT_RECEIVED` → ativa, `PAYMENT_OVERDUE` → inadimplente (com carência), `SUBSCRIPTION_INACTIVATED` → suspensa, `SUBSCRIPTION_DELETED` → cancelada.
4. Reembolso e chargeback (`PAYMENT_REFUNDED`, `PAYMENT_CHARGEBACK_REQUESTED`…) **não** mudam o acesso sozinhos: vão para revisão humana.

Teste tudo no **sandbox** do provedor antes de ligar produção. Configure no Asaas o e-mail de alerta de falha do webhook: se ele falhar várias vezes, a fila de envios pode ser interrompida.

## Operação do dia a dia

Reembolso, cobrança duplicada, cliente que não consegue cancelar, plano errado: a skill `customer-billing-ops` do ECC (`affaan-m/ECC`, pasta `skills/customer-billing-ops`) guia o atendimento. Ela usa Stripe por padrão; com Asaas ou Mercado Pago, adapte os passos ao painel deles.

## Nota fiscal do SaaS

Você também precisa emitir nota fiscal de serviço (NFS-e) das assinaturas. O Asaas, por exemplo, oferece emissão de notas atrelada à cobrança; senão, use o emissor da sua prefeitura ou um serviço de emissão. Converse com seu contador sobre o código de serviço e o regime.
