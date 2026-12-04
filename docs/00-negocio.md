# 0. O negócio antes do sistema

Um SaaS é um contrato recorrente com um cliente, entregue por software. Antes de qualquer tela, estas decisões precisam estar escritas em `docs/SAAS-NEGOCIO.md` no seu projeto. A IA propõe; quem decide é o dono.

## Quem paga e por quê

| Pergunta | Exemplo |
| --- | --- |
| Quem é o cliente (quem assina) | Escritório contábil com 3 a 30 pessoas |
| Quem usa no dia a dia | Contadores, assistentes, e o cliente do escritório pelo portal |
| Qual dor o produto resolve, em uma frase | "Para de caçar XML e guia no e-mail dos clientes" |
| O que o cliente usa hoje (concorrente real) | Planilha, sistema legado, outro SaaS |
| Por que trocaria | Tempo economizado por mês, risco de multa evitado |

## Como cobrar

| Modelo | Quando funciona | Cuidado |
| --- | --- | --- |
| Por **módulo** | Clientes com necessidades diferentes | Catálogo claro; ver [04-planos-e-modulos.md](04-planos-e-modulos.md) |
| Por **assento** (usuário) | Valor cresce com a equipe | Incentiva compartilhar senha; limite contatos externos à parte |
| Por **uso** (empresas atendidas, documentos, envios) | Custo seu cresce com o uso | Aviso antes do limite; nunca surpresa na fatura |
| **Pacote** (plano) com limites | Venda simples | Exceções por cliente vão aparecer: modele desde o início |

Quase sempre é uma combinação: plano (pacote de módulos) + limite de uso + módulos avulsos.

## Contrato

- **Prazo:** mensal ou anual. Reajuste por índice (IPCA, IGP-M) só vale em contrato de **1 ano ou mais**, e reajuste com periodicidade menor que um ano é nulo pela Lei 10.192/2001, art. 2º, § 1º. Detalhes em [05-cobranca.md](05-cobranca.md).
- **Preço negociado:** desconto para um cliente tem **validade**. Sem data, vira preço para sempre.
- **Cancelamento:** como avisar, até quando usa, como exporta os dados ([COMPLIANCE.md](../COMPLIANCE.md), seção 5).
- **Dados:** quem é controlador e operador (LGPD), escrito no contrato e no acordo de tratamento de dados.

## Métricas que o painel precisa mostrar

| Métrica | Conta |
| --- | --- |
| MRR (receita recorrente mensal) | Soma das assinaturas ativas, mensalizadas |
| Churn de clientes | Cancelados no mês ÷ ativos no início do mês |
| Churn de receita | MRR perdido (cancelamentos + reduções) ÷ MRR do início |
| Expansão | MRR ganho com upgrades e módulos novos |
| Inadimplência | Valor vencido ÷ valor faturado |
| CAC | Gasto comercial e de marketing ÷ clientes novos |
| Custo por cliente | Infraestrutura + e-mail/WhatsApp + suporte + taxas de pagamento, por cliente |
| Margem por cliente | (Receita − custo) ÷ receita |
| LTV | Receita mensal média × margem ÷ churn mensal |

Custo e margem **por cliente** mostram quem dá prejuízo (muito suporte, muito armazenamento) antes que o plano todo dê.

## Decisões que são do dono, não da IA

Preço, desconto, índice de reajuste, régua de cobrança, prazo de carência, o que entra em cada plano, texto de contrato e política de cancelamento. A IA monta as telas e as regras; os valores vêm do dono.
