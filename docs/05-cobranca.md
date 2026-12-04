# 5. Cobrança

## Regra de ouro

**O acesso muda pelo estado salvo no banco, atualizado pelo aviso (webhook) do provedor de pagamento.** Nunca libere pelo "voltar do checkout" no navegador: qualquer pessoa abre essa URL.

## Provedores

| Provedor | Bom para | Como validar o webhook (documentação oficial) |
| --- | --- | --- |
| **Asaas** | Pix, boleto e cartão com assinatura recorrente | Token escolhido por você (32 a 255 caracteres) que chega no cabeçalho `asaas-access-token`. Não há assinatura HMAC: compare em tempo constante. O token só aparece na criação: guarde em variável de ambiente |
| **Mercado Pago** | Pix e cartão | Cabeçalho `x-signature` (`ts=…,v1=…`) validado com a assinatura secreta + `x-request-id` + `data.id` |
| **Stripe** | Cartão internacional | Cabeçalho `Stripe-Signature` com o segredo do endpoint |

Para todos:
1. Recuse sem segredo configurado (falha fechada).
2. Grave cada evento numa tabela com índice único `(provedor, id_do_evento)`: evento repetido responde 200 sem processar de novo.
3. Responda rápido e processe em segundo plano.
4. Reembolso e contestação (chargeback) **não** mudam o acesso sozinhos: vão para revisão humana do Financeiro.
5. Teste tudo no **sandbox** antes de produção.

## Ciclo de vida da assinatura

```
trial ──pagou──► ativa ──não pagou──► inadimplente ──fim da carência──► suspensa
                  ▲                       │ pagou                          │
                  └───────────────────────┘                                │
cancelou ──► cancelada ──► quarentena (exportação) ──► expurgada ◄─────────┘ (sem regularizar)
```

| Estado | Acesso |
| --- | --- |
| `trial`, `ativa` | Completo, conforme plano e exceções |
| `inadimplente` | Completo + aviso fixo, até o fim da carência |
| `suspensa` | Só a tela de assinatura e a exportação |
| `cancelada` / `quarentena` | Leitura e exportação; nada novo entra |
| `expurgada` | Nenhum |

## Régua de cobrança

Sequência automática de avisos, com prazos e textos definidos pelo dono. Ponto de partida:

| Quando | Canal | Mensagem |
| --- | --- | --- |
| 5 dias antes do vencimento | E-mail | Fatura disponível, com link |
| No vencimento | E-mail + notificação no sistema | Lembrete |
| 1 dia depois | E-mail + WhatsApp (API oficial) | Pagamento não identificado |
| 3 dias depois | E-mail + aviso fixo no sistema | Risco de suspensão, data exata |
| Fim da carência (ex.: 7 dias) | E-mail | Conta suspensa; como regularizar e exportar |
| 30 dias depois | E-mail + tarefa para o Financeiro | Contato humano antes de cancelar |

Regras: a régua para assim que o pagamento é confirmado; mensagens de cobrança são **de serviço** (não marketing) e não podem ser desligadas pelo cliente ([08-operacao-e-comunicacao.md](08-operacao-e-comunicacao.md)); cada envio fica registrado.

## Reajuste anual

- Previsto **no contrato**, com o índice (IPCA, IGP-M ou outro) e a data-base.
- Pela Lei 10.192/2001 (art. 2º), reajuste por índice é admitido em contrato de **1 ano ou mais**, e é **nula** a estipulação com periodicidade inferior a um ano.
- **Aviso 30 dias antes**, com valor atual, índice aplicado e valor novo (prazo de aviso é decisão do negócio; 30 dias é o que este roteiro recomenda).
- Tela no Financeiro: lista dos reajustes do mês seguinte, com o impacto no MRR, para aprovar em lote ou deixar algum cliente de fora (com motivo).
- Preço negociado com validade e versões de plano ([04-planos-e-modulos.md](04-planos-e-modulos.md)) seguem as próprias datas; o reajuste incide sobre o valor vigente.

## Troca de plano com cálculo proporcional

Para ciclo mensal (adapte para anual):

```
dias_restantes  = dias até o fim do ciclo atual
credito         = valor_atual × dias_restantes / dias_do_ciclo
cobranca_agora  = valor_novo  × dias_restantes / dias_do_ciclo − credito
```

- **Upgrade:** vale na hora; cobra `cobranca_agora` (se positivo) e a próxima fatura já vem no valor novo.
- **Downgrade:** vale na **próxima renovação** (evita crédito a devolver e abuso). Antes, a tela mostra o que o cliente perde (módulos, limites) e o que acontece com dados acima do novo limite.
- Preço negociado em vigor: o sistema avisa que a troca encerra o desconto, se for o caso.
- Confira como o seu provedor trata troca de valor em assinatura ativa; às vezes é melhor emitir uma cobrança avulsa da diferença.

## Nota fiscal do SaaS

Você emite nota fiscal de serviço (NFS-e) das assinaturas. Alguns provedores emitem junto com a cobrança; senão, use o emissor da prefeitura ou o Emissor Nacional. Código de serviço e regime com o contador.

## Operação do dia a dia

Reembolso, cobrança duplicada, cliente que não consegue cancelar: a skill `customer-billing-ops` do ECC ([affaan-m/ECC](https://github.com/affaan-m/ECC)) guia o atendimento (pensada para Stripe; adapte ao seu provedor).
