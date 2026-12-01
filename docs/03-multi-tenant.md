# 3. Multi-tenant: um banco, vários clientes, nenhum vazamento

Modelo: **banco único, coluna `tenant_id`** em toda tabela com dado de cliente. É o padrão certo para até alguns milhares de clientes e o único viável no cPanel.

## Peças (todas em `exemplos/laravel/`)

| Arquivo | Papel |
| --- | --- |
| `app/Support/TenantAtual.php` | Guarda o cliente da requisição. Registrado como `scoped` no `AppServiceProvider` |
| `app/Models/Scopes/TenantScope.php` | Filtra toda consulta por `tenant_id`. **Sem cliente definido, devolve nada** (falha fechada) |
| `app/Models/Concerns/PertenceAoTenant.php` | Trait para os models: aplica o scope, preenche `tenant_id` ao criar e impede mover registro de cliente |
| `app/Http/Middleware/DefinirTenant.php` | Pega o cliente do **usuário logado** (nunca da URL ou do formulário) e barra suspensos/cancelados |
| `bootstrap/app.php` | Põe o `DefinirTenant` **antes** do route model binding (senão tudo dá 404) |
| `database/migrations/…_adicionar_tenant_id.php` | Converte o sistema atual sem perder dados |
| `tests/Feature/IsolamentoEntreClientesTest.php` | Prova que A não vê, não abre e não grava dado de B |

## Passo a passo no sistema que já existe

1. **Backup do banco.**
2. Liste as tabelas com dado de cliente e as globais (diagnóstico).
3. Rode a migration de `tenants`/`assinaturas`/`webhook_eventos`/`auditoria`.
4. Rode a migration de `tenant_id` com a lista das suas tabelas: ela cria o "Cliente atual", amarra todos os dados nele e só depois torna a coluna obrigatória.
5. Adicione `use PertenceAoTenant;` em cada model dessas tabelas.
6. Proteja as rotas com `['auth', 'tenant']`.
7. Adapte e rode o teste de isolamento. **Ele passa antes de entrar qualquer cliente novo.**

## Cuidados que o scope não cobre

| Situação | O que fazer |
| --- | --- |
| `DB::table(...)` e SQL cru | O scope só vale para Eloquent. Filtre `tenant_id` à mão ou troque por model |
| Jobs da fila | Passe o `tenant_id` no job e rode dentro de `TenantAtual::comoTenant()` |
| Comandos agendados | Percorra os clientes com `Tenant::each()` e `comoTenant()` |
| Validação `unique` e `exists` | `Rule::unique('pedidos')->where('tenant_id', $id)` |
| Arquivos | Caminho com o cliente: `tenants/{tenant_id}/…`, e download sempre conferindo o dono |
| Cache | Chave com o cliente: `"tenant:{$id}:relatorio"` |
| Buscas full-text, exports, relatórios | Conferir filtro; são os vazamentos mais comuns |
| Super Admin | `withoutGlobalScope(TenantScope::class)` só no painel `/admin`, com registro na `auditoria` |

## Teste manual rápido

Crie duas empresas, um usuário em cada, um registro em cada. Logado como A, troque o ID na URL para o registro de B: tem de dar 404. Repita em exportação, busca, download de arquivo e API.
