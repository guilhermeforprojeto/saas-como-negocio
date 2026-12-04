# 1. Diagnóstico

A IA preenche esta ficha em `docs/SAAS-DIAGNOSTICO.md` no projeto do usuário antes de mudar qualquer coisa.

## Do sistema

| Pergunta | Como descobrir |
| --- | --- |
| Linguagem, framework e versão | Arquivos de dependência (`package.json`, `composer.json`, `pyproject.toml`, `go.mod`…) |
| Banco e versão | Configuração de conexão, migrations. **Versão sem suporte do fabricante é bloqueio** (ex.: PostgreSQL 10, sem correções desde novembro de 2022) |
| Tabelas com dado de cliente | Vão ganhar `tenant_id` |
| Tabelas globais | Iguais para todos (cidades, tabelas fiscais, catálogo de módulos): **não** ganham `tenant_id` |
| Login e sessão hoje | Rotas e middleware de autenticação |
| Arquivos enviados | Onde ficam, quem baixa, como o caminho é montado |
| Tarefas em segundo plano | Filas, agendamentos, scripts no cron |
| Integrações | E-mail, WhatsApp, pagamento, APIs de governo |
| Quem já usa | Hoje é um cliente só? Há dados reais em produção? |

## Da hospedagem

| Pergunta | Por quê |
| --- | --- |
| Onde roda (cPanel, VPS, nuvem, máquina local) | Define como rodam filas e tarefas; ver [09-hospedagem.md](09-hospedagem.md) |
| A conta é compartilhada com outros sites em produção? | Se sim, vale a regra: o SaaS não toca nada dos outros projetos |
| Processo contínuo é permitido? | Sem ele, fila e agenda rodam por cron |
| Há proxy ou CDN na frente (Cloudflare)? | Muda de onde vem o IP real do usuário ([COMPLIANCE.md](../COMPLIANCE.md)) |
| Backup: onde, com que frequência, já foi restaurado? | Backup nunca restaurado não conta |
| Ambientes: local, homologação, produção existem? | Toda mudança passa por homologação |

## Do negócio

As respostas de [00-negocio.md](00-negocio.md). Sem elas, planos e cobrança viram chute.
