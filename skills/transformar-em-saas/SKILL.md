---
name: transformar-em-saas
description: Transforma um sistema que atende um cliente só em SaaS multi-cliente rodando em hospedagem cPanel, sem Docker. Use quando o usuário pedir para virar SaaS, multi-tenant, multi-empresa, cobrar assinatura, planos, Super Admin ou rodar no cPanel. Fases com tenant_id, planos, cobrança (Asaas, Mercado Pago, Stripe) com webhook, Super Admin, LGPD e deploy por cron.
---

# Transformar em SaaS (cPanel, sem Docker)

Referência completa: https://github.com/guilhermeforprojeto/saas-no-cpanel (AGENTS.md, docs/, exemplos/laravel/, COMPLIANCE.md). Se não tiver acesso à internet, use o que está abaixo.

## Regras

1. Nunca apagar dados: tabela ganha `tenant_id` com backfill, nunca é recriada. Backup antes de migrar produção. Migrations reversíveis.
2. `tenant_id` sempre do usuário logado. Nunca de URL, formulário ou header.
3. Isolamento por *global scope* que **falha fechado** (sem cliente definido = consulta vazia). MySQL não tem RLS: testes de isolamento obrigatórios antes de cliente real.
4. O middleware que define o cliente roda **antes** do route model binding (no Laravel: `prependToPriorityList(before: SubstituteBindings::class, prepend: DefinirTenant::class)`).
5. Chaves só no `.env`. Webhook sempre validado e idempotente (tabela com único `provedor + evento_id`).
6. Acesso muda pelo estado no banco atualizado pelo webhook, nunca pelo retorno do checkout.
7. Sem processo contínuo: fila `database` + cron a cada minuto com `schedule:run` e `queue:work --stop-when-empty`.
8. Mostrar o resultado e esperar "ok" ao fim de cada fase. Registrar em `docs/SAAS-PROGRESSO.md`.

## Fases

0. **Diagnóstico:** stack, PHP e MySQL do cPanel, cron, Terminal, Composer, tabelas com dado de cliente vs. globais → `docs/SAAS-DIAGNOSTICO.md`.
1. **Tenants:** tabela `tenants`, `tenant_id` + índice + FK nas tabelas de cliente, backfill no "Cliente atual", trait nos models, middleware. Teste de isolamento passando.
2. **Usuários e papéis:** dono/admin/membro, cadastro de empresa nova, convite.
3. **Planos e limites:** `config/planos.php`, middleware `plano:recurso`, tela de upgrade.
4. **Cobrança:** Asaas (header `asaas-access-token`, comparar com `hash_equals`), Mercado Pago (`x-signature` + `x-request-id`) ou Stripe (`Stripe-Signature`). Ciclo: trial → ativa → inadimplente (carência) → suspensa → cancelada → quarentena → expurgada. Reembolso e chargeback vão para revisão humana. Testar no sandbox.
5. **Super Admin:** Filament em `/admin`, só `super_admin`; impersonate com motivo e auditoria.
6. **Operação:** comandos agendados de trial, carência e expurgo; e-mails; cancelamento pelo cliente.
7. **Conformidade:** retenção (fiscal 6 anos; protocolo 10; logs de acesso ≥ 6 meses com IP e porta), aceite de termos versionado, exportação, expurgo sem `legal_hold`. Confirmar prazos com contador e advogado.
8. **Deploy:** `.cpanel.yml`, document root em `/public`, `.env`, cron, backup externo, homologação.
9. **Segurança:** revisão com https://github.com/guilhermeforprojeto/seguranca-com-ia no modo SaaS.

Comece pela fase 0 agora.
