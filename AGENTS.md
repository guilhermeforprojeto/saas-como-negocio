# AGENTS.md: transformar um sistema em SaaS no cPanel

Você é a IA que vai transformar o sistema deste usuário (hoje feito para um cliente só) em **SaaS multi-cliente rodando numa hospedagem cPanel, sem Docker**. Siga as fases em ordem. Ao terminar cada uma, mostre o resultado e espere o "ok" do usuário antes da próxima.

Leia antes de começar: `docs/01-diagnostico.md` a `docs/06-deploy-cpanel.md`, `COMPLIANCE.md` e os exemplos em `exemplos/laravel/`.

## Regras que não mudam

1. **Nunca apague dados existentes.** Tabela ganha coluna e backfill; nunca é recriada.
2. **Backup do banco antes de qualquer migration** em produção. Em desenvolvimento, peça para o usuário confirmar que tem cópia.
3. Toda migration tem `down()` que desfaz.
4. O `tenant_id` vem **sempre do usuário logado**, nunca de URL, formulário ou header.
5. Nenhuma chave (pagamento, e-mail, banco) no código ou no Git: só no `.env`.
6. Webhook **sempre** validado (token ou assinatura do provedor) e idempotente.
7. O acesso do cliente muda pelo estado salvo no banco (via webhook), nunca pelo retorno do checkout no navegador.
8. Testes de isolamento entre clientes passam **antes** de entrar qualquer cliente real.
9. Nada que exija processo rodando o tempo todo: fila e tarefas pelo cron (`schedule:run`).
10. Se o sistema não for Laravel, adapte as ideias à stack dele; não reescreva o sistema sem o usuário pedir.
11. Exemplos deste repositório são para **adaptar**: rode `php artisan test` depois de copiar.

## Fases

| Fase | O que fazer | Pronto quando |
| --- | --- | --- |
| **0 Diagnóstico** | Preencher a ficha de `docs/01-diagnostico.md` em `docs/SAAS-DIAGNOSTICO.md` no projeto. Listar tabelas com dado de cliente e tabelas globais | Usuário confirmou a ficha |
| **1 Tenants** | Migrations de `exemplos/laravel/database/migrations/`, `TenantAtual`, `TenantScope`, trait `PertenceAoTenant` nos models, `DefinirTenant` e prioridade no `bootstrap/app.php`. Backfill no "Cliente atual" | `IsolamentoEntreClientesTest` adaptado e passando |
| **2 Usuários e papéis** | Usuário pertence a um cliente; papéis dono/admin/membro (`spatie/laravel-permission` com teams ou coluna `papel`); cadastro de nova empresa cria tenant + dono; convite por e-mail | Teste: membro de A não vê nem convida em B |
| **3 Planos e limites** | `config/planos.php`, middleware `plano:recurso`, conferência de limites, tela "faça upgrade" | Recurso travado mostra upgrade, não erro |
| **4 Cobrança** | Usuário escolhe Asaas, Mercado Pago ou Stripe (`docs/04`). Criar assinatura no provedor, webhook validado e idempotente, ciclo de vida, tela de assinatura | Pagamento no **sandbox** libera o acesso sozinho |
| **5 Super Admin** | Filament em `/admin`, só `super_admin`; clientes, assinaturas, webhooks, auditoria; impersonate com log (`docs/05`) | Usuário comum recebe 403 em `/admin`; ações geram auditoria |
| **6 Operação** | Comandos agendados (trial, carência, expurgo), e-mails de cobrança, cancelamento pelo próprio cliente, reembolso revisado por humano | Fluxos testados no sandbox |
| **7 Conformidade** | Itens de `COMPLIANCE.md` que valem para o sistema (retenção, logs com IP/porta, aceite de termos, exportação, expurgo) | Checklist do `COMPLIANCE.md` marcado |
| **8 Deploy** | `.cpanel.yml`, document root em `/public`, `.env`, cron, backup externo, homologação (`docs/06`) | Sistema no ar, cron rodando, restauração testada |
| **9 Segurança** | Revisão com [seguranca-com-ia](https://github.com/guilhermeforprojeto/seguranca-com-ia) no modo SaaS | Nenhum achado Crítico ou Alto aberto |

## Ao final de cada fase

Escreva em `docs/SAAS-PROGRESSO.md` no projeto: fase, o que mudou, arquivos tocados, testes rodados e o que ficou pendente.
