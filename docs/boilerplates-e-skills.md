# Boilerplates e skills de SaaS

Conferido em 2026-12-01 nos repositórios de origem. Servem como **referência** de como outros resolveram as mesmas partes; este roteiro não depende de nenhum deles.

## Boilerplates

| Projeto | Stack | Bom como referência para |
| --- | --- | --- |
| [wasp-lang/open-saas](https://github.com/wasp-lang/open-saas) | React, Node, Prisma, PostgreSQL | Telas de administração e fluxo de assinatura |
| [ixartz/SaaS-Boilerplate](https://github.com/ixartz/SaaS-Boilerplate) | Next.js, Drizzle, PostgreSQL, Clerk | Organizações, convites e papéis |
| [metavert-io/lastsaas](https://github.com/metavert-io/lastsaas) | Go, React, MongoDB | Chaves de API, créditos de uso e métricas |

Começar de um boilerplate vale para um produto **novo** na mesma stack. Para um sistema que já existe, o caminho é adaptar o que você tem seguindo as fases do [AGENTS.md](../AGENTS.md).

## Skills

| Skill | Caminho | Licença | Uso aqui |
| --- | --- | --- | --- |
| [borghei/Claude-Skills](https://github.com/borghei/Claude-Skills) · `saas-scaffolder` | `engineering/saas-scaffolder/SKILL.md` | MIT + Commons Clause (não pode vender a skill como produto) | Checklist de autenticação, cobrança e isolamento |
| [davila7/claude-code-templates](https://github.com/davila7/claude-code-templates) · `saas-multi-tenant` | `cli-tool/components/skills/development/saas-multi-tenant/SKILL.md` | MIT | Padrões de `tenant_id`, índices compostos e Row-Level Security no PostgreSQL |
| [affaan-m/ECC](https://github.com/affaan-m/ECC) · `customer-billing-ops` | `skills/customer-billing-ops/SKILL.md` | MIT | Atendimento de cobrança (pensada para Stripe) |
| [ixartz/SaaS-Boilerplate](https://github.com/ixartz/SaaS-Boilerplate) · `saas-builder` | `skills/saas-builder/SKILL.md` | MIT | Organizações e papéis |

Confira a licença de cada um antes de copiar código: este repositório só aponta para eles.
