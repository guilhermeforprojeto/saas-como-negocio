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
6. Ligue no painel do provedor o **e-mail de alerta de falha do webhook** (quando ele oferecer), apontando para a área Operação. Webhook parado em silêncio é cliente pagando e ficando suspenso.

## Pix Automático

Pagamento recorrente por Pix, criado pelo Banco Central, em funcionamento desde 16/06/2025 ([guia de implementação do Banco Central](https://www.bcb.gov.br/content/estabilidadefinanceira/pix/guia_pix_automatico.pdf)).

1. O cliente autoriza **uma vez** no app do banco dele; as cobranças seguintes saem sozinhas na data combinada.
2. Só pode receber por Pix Automático **pessoa jurídica com CNPJ ativo** (Resolução BCB nº 402/2024, art. 11-T, que alterou o regulamento do Pix). Você contrata pelo seu banco ou provedor de pagamento.
3. O pagador pode definir **valor máximo** e **cancelar a autorização** a qualquer momento pelo app. Por isso:
   - Reajuste ou troca de plano acima do valor máximo pode não ser pago: avise antes e peça nova autorização.
   - Autorização cancelada entra na régua como "forma de pagamento removida".
4. Regras de nova tentativa e de prazos mudam com o regulamento: confirme no [regulamento do Pix](https://www.bcb.gov.br/estabilidadefinanceira/pix) e com o seu provedor.

## Conciliação diária

Todo dia, uma tarefa compara **o que o provedor diz que recebeu** com **o que o sistema marcou como pago**:

1. Pago no provedor e não no sistema → webhook perdido: processa e alerta a Operação.
2. Pago no sistema e não no provedor → erro grave: alerta o Financeiro na hora.
3. Valor diferente → revisão humana.

O relatório do dia fica no painel do Financeiro.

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

## Impostos sobre a receita do SaaS

Os impostos da **empresa dona do SaaS** (regime tributário, ISS do município, retenções) mudam o preço mínimo de cada plano. Some-os ao custo por cliente antes de definir preço.

A Reforma Tributária do consumo ([Lei Complementar nº 214/2025](https://www.planalto.gov.br/ccivil_03/leis/lcp/lcp214.htm)) cria o IBS e a CBS, com transição de 2026 a 2033, quando ISS e ICMS deixam de existir. Como isso afeta o seu regime, a nota e o preço: **confirmar com o contador**.

## Operação do dia a dia

Reembolso, cobrança duplicada, cliente que não consegue cancelar: a skill `customer-billing-ops` do ECC ([affaan-m/ECC](https://github.com/affaan-m/ECC)) guia o atendimento (pensada para Stripe; adapte ao seu provedor).
