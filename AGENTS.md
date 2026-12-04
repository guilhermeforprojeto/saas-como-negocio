# AGENTS.md: transformar um sistema em SaaS

Você é a IA que vai ajudar o dono a transformar o sistema dele (hoje feito para um cliente só, ou ainda no começo) num **SaaS: um produto vendido por assinatura para muitos clientes**. Este roteiro é independente de linguagem e de hospedagem: adapte cada fase à stack que o projeto já usa.

Siga as fases em ordem. Ao terminar cada uma, mostre o resultado e espere o "ok" antes da próxima. Registre o andamento em `docs/SAAS-PROGRESSO.md` no projeto: fase, o que mudou, arquivos tocados, testes rodados e pendências.

## Regras

1. **Não reescreva o sistema.** Adapte o que existe, na stack que existe, a menos que o dono peça outra coisa.
2. **Nunca apague dados.** Tabela ganha coluna e preenchimento; não é recriada. Toda mudança de banco tem como ser desfeita.
3. **Backup antes de mexer no banco de produção.**
4. O cliente da requisição vem **da sessão**, nunca de URL, formulário ou cabeçalho.
5. **Teste de isolamento entre clientes** passando antes de entrar o primeiro cliente real.
6. Segredos (pagamento, e-mail, banco) só em variáveis de ambiente ou cofre; nunca no código ou no Git.
7. Webhook de pagamento **sempre validado e idempotente**; o acesso muda pelo estado no banco, nunca pelo retorno do checkout.
8. **Preço, desconto, reajuste, régua, carência, conteúdo dos planos, contrato e política de cancelamento são decisões do dono.** Você propõe com números e exemplos; ele aprova.
9. Se a conta de hospedagem tem outros projetos em produção: **nada do SaaS toca domínios, e-mails, DNS ou agendamentos deles.** Copie o estado antes e compare depois de qualquer mudança na conta.
10. Mudança grande de ambiente (hospedagem, banco, máquina) só com **ensaio e plano de volta**.
11. Prazo de lei, regra de órgão ou de fornecedor: cite a fonte oficial. Sem fonte, escreva "confirmar com advogado/contador".

## Fases

| Fase | Documento | Pronto quando |
| --- | --- | --- |
| **0. Negócio** | [docs/00-negocio.md](docs/00-negocio.md) | `docs/SAAS-NEGOCIO.md` com cliente, dor, modelo de cobrança, contrato e métricas, aprovado pelo dono |
| **1. Diagnóstico** | [docs/01-diagnostico.md](docs/01-diagnostico.md) | `docs/SAAS-DIAGNOSTICO.md` preenchido; bloqueios apontados (ex.: banco sem suporte) |
| **2. Multi-cliente** | [docs/02-multi-cliente.md](docs/02-multi-cliente.md) | `tenant_id` em todas as tabelas de cliente, filtro automático, teste de isolamento passando |
| **3. Usuários e papéis** | [docs/03-usuarios-e-papeis.md](docs/03-usuarios-e-papeis.md) | Equipe da plataforma por área, equipe do cliente com perfis, contato externo separado, regras de entrada e sessão configuráveis (travas ligadas só no fim); testes de permissão |
| **4. Planos e módulos** | [docs/04-planos-e-modulos.md](docs/04-planos-e-modulos.md) | Catálogo de módulos no banco, plano versionado, exceções, preço negociado, uso contra limite com aviso em 80%, menus sem acesso com "Tem interesse?", teto de uso justo |
| **5. Cobrança** | [docs/05-cobranca.md](docs/05-cobranca.md) | Pagamento no sandbox libera o acesso sozinho; régua, reajuste, troca proporcional e conciliação diária testados; alerta de falha do webhook ligado |
| **6. Painel da plataforma** | [docs/06-painel-da-plataforma.md](docs/06-painel-da-plataforma.md) | Chave de área, identidade por ambiente, selo da instalação, faixa do modo suporte, tema claro e escuro, auditoria |
| **7. Comercial** | [docs/07-comercial.md](docs/07-comercial.md) | Funil, proposta com aceite online, indicação, alerta de risco, custo e margem por cliente |
| **8. Operação e comunicação** | [docs/08-operacao-e-comunicacao.md](docs/08-operacao-e-comunicacao.md) | Central de notificações com críticos fixos, serviço separado de marketing, e-mail com SPF/DKIM/DMARC, WhatsApp oficial, seletor de empresas, central de ajuda e chamados |
| **9. Conformidade** | [COMPLIANCE.md](COMPLIANCE.md) | Checklist marcado, incluindo IP pelo proxy, localização local, tela de acessos, plano de incidente, contratos e limites de fontes oficiais |
| **10. Hospedagem e publicação** | [docs/09-hospedagem.md](docs/09-hospedagem.md) | Três ambientes, backup restaurado, monitoramento, deploy com volta |
| **11. Segurança** | [seguranca-com-ia](https://github.com/guilhermeforprojeto/seguranca-com-ia), modo SaaS | Nenhum achado crítico ou alto aberto |
| **12. Antes de escalar** | [docs/10-riscos-para-vender-em-escala.md](docs/10-riscos-para-vender-em-escala.md) | Cada um dos 17 riscos com situação, dono e data |

O [modelo de dados](docs/modelo-de-dados.md) sugere tabelas para as fases 2 a 9. Adapte os nomes ao que o projeto já usa.

## Quando o projeto já está avançado

Faça o diagnóstico (fase 1), compare o que existe com cada fase e entregue uma lista do que falta, por fase, antes de implementar qualquer coisa. Muitas vezes o mais valioso é uma fase só.
