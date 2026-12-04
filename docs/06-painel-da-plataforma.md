# 6. Painel da plataforma

O painel onde a sua equipe opera o SaaS. Separado da área do cliente e do portal.

## Chave de área

Perto do botão **Sair**, uma chave com as áreas que a pessoa tem ([03-usuarios-e-papeis.md](03-usuarios-e-papeis.md)): **Operação · Financeiro · Comercial · Marketing · Sistema**. Trocar de área troca o menu e a tela inicial; quem tem uma área só não vê a chave.

| Área | Tela inicial |
| --- | --- |
| Operação | Clientes com problema: erros, filas paradas, integrações falhando, pedidos de suporte |
| Financeiro | Vencendo, vencidos, régua em andamento, reajustes do próximo mês, reembolsos para aprovar |
| Comercial | Funil, propostas aguardando aceite, clientes em risco de cancelamento |
| Marketing | Campanhas, segmentos, taxa de descadastro |
| Sistema | Catálogo de módulos, versões de plano, configurações, saúde da instalação |

## Identidade por ambiente

Três ambientes visíveis para pessoas diferentes, e três instalações (local, homologação, produção). Ninguém pode confundir onde está.

| Ambiente | Cor | Nome escrito | Título da aba |
| --- | --- | --- | --- |
| Painel da plataforma | Própria (ex.: grafite) | "Plataforma" | `Plataforma · Nome do SaaS` |
| Área do cliente | Cor do produto | Nome do cliente logado | `Nome do cliente · Nome do SaaS` |
| Portal do contato externo | Neutra, com o logo do cliente quando houver | Nome do cliente | `Portal · Nome do cliente` |

**Selo da instalação**, sempre visível, fora da produção:
- `LOCAL` e `HOMOLOGAÇÃO` em faixa colorida no topo e no título da aba (ex.: `[HOMOLOG] Plataforma · …`).
- Produção sem selo (ou discreto só no painel da plataforma).
- E-mails enviados fora da produção levam o prefixo no assunto e só vão para endereços de teste.

**Faixa do modo suporte:** quando alguém da plataforma está dentro da conta de um cliente, uma faixa fixa mostra **quem**, **em qual cliente**, o **tempo restante** e o botão **Encerrar**. A sessão termina sozinha ao zerar.

## Tema claro e escuro

Nos três ambientes: **claro, escuro e automático** (segue o sistema), com a escolha guardada por usuário. Cores por variáveis (tokens), contraste de texto **de pelo menos 4,5:1** medido nos dois temas ([WCAG 2.2, critério 1.4.3](https://www.w3.org/TR/WCAG22/#contrast-minimum)). A cor de identidade de cada ambiente e o selo continuam reconhecíveis no escuro.

## Ações e auditoria

| Ação | Regra |
| --- | --- |
| Mudar plano, exceção ou limite | Auditoria com antes, depois, quem e motivo |
| Preço negociado | Valor, validade, quem aprovou; acima da alçada pede aprovação |
| Estender trial ou carência | Auditoria |
| Modo suporte | Motivo, tempo limite, registro de início, fim e ações |
| `legal_hold` | Bloqueia expurgo; exige motivo |
| Exportar dados do cliente | Gera o pacote de portabilidade ([COMPLIANCE.md](../COMPLIANCE.md)) |
| Excluir cliente | Não existe botão direto: só cancelamento → quarentena → expurgo |

## Métricas

MRR, churn de clientes e de receita, expansão, inadimplência, testes grátis que acabam nos próximos 7 dias, uso contra limite, custo e margem por cliente ([00-negocio.md](00-negocio.md)), webhooks e envios com falha.
