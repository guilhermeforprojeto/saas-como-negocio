# Boilerplates e skills de SaaS: o que serve no cPanel

Conferido em 2026-12-01 nos repositórios de origem.

## Por que não usar um boilerplate pronto

| Opção | Roda em cPanel sem Docker? | Motivo |
| --- | --- | --- |
| [wasp-lang/open-saas](https://github.com/wasp-lang/open-saas) | **Não** | Prisma com `provider = "postgresql"`; o cPanel comum tem MySQL/MariaDB. Precisa de Node rodando o tempo todo |
| [ixartz/SaaS-Boilerplate](https://github.com/ixartz/SaaS-Boilerplate) | **Só com "Setup Node.js App" e Postgres externo** | Next.js 16, Drizzle com `pg`/PGlite, Clerk. Next exige processo Node permanente; muitos planos limitam memória e processos |
| [metavert-io/lastsaas](https://github.com/metavert-io/lastsaas) | **Não** | Go + MongoDB + Dockerfile; não há MongoDB no cPanel |
| **Laravel + MySQL/MariaDB** | **Sim** | PHP e MySQL estão em todo cPanel; o cron substitui o worker; deploy pelo Git do cPanel |

## Skills e referências

| Item | Caminho | Licença | Stack | Como usar aqui |
| --- | --- | --- | --- | --- |
| [borghei/Claude-Skills](https://github.com/borghei/Claude-Skills) · `saas-scaffolder` | `engineering/saas-scaffolder/SKILL.md` | **MIT + Commons Clause** (não pode vender a skill como produto) | Next.js, Drizzle, Stripe | Checklist de auth, billing e isolamento; não se aplica direto ao cPanel |
| [davila7/claude-code-templates](https://github.com/davila7/claude-code-templates) · `saas-multi-tenant` | `cli-tool/components/skills/development/saas-multi-tenant/SKILL.md` | MIT | PostgreSQL RLS, TypeScript | Princípios valem (tenant_id obrigatório, índices compostos, admin cross-tenant seguro). RLS não existe no MySQL → global scope + testes |
| [affaan-m/ECC](https://github.com/affaan-m/ECC) · `customer-billing-ops` | `skills/customer-billing-ops/SKILL.md` | MIT | Stripe | Operação de assinaturas (reembolso, renovação falhou, cancelamento) na fase 6 |
| [wasp-lang/open-saas](https://github.com/wasp-lang/open-saas) | — | MIT | React, Node, Prisma | Referência de telas de Super Admin |
| [ixartz/SaaS-Boilerplate](https://github.com/ixartz/SaaS-Boilerplate) · `saas-builder` | `skills/saas-builder/SKILL.md` | MIT | Next.js, Drizzle, Clerk | Referência de organizações e RBAC |
| [metavert-io/lastsaas](https://github.com/metavert-io/lastsaas) | — | MIT | Go, React, MongoDB | Referência de chaves de API, créditos e métricas |
| [stancl/tenancy](https://github.com/archtechx/tenancy) | — | MIT | Laravel | Alternativa ao trait deste repositório (modo *single database*); versão atual exige PHP ≥ 8.4 |

Confira a licença de cada um antes de copiar código: este repositório só aponta para eles.
