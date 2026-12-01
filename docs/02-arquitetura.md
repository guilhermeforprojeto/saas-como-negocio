# 2. Arquitetura

```
Navegador (cliente)          Navegador (você, Super Admin)        Asaas / Mercado Pago / Stripe
        │                               │                                   │ webhook
        ▼                               ▼                                   ▼
┌──────────────────────────── Hospedagem cPanel ─────────────────────────────────────┐
│  Laravel (public/ como document root)                                              │
│   ├─ Área do cliente   /…        auth + tenant  → tudo filtrado por tenant_id       │
│   ├─ Super Admin       /admin    Filament, só users.super_admin                     │
│   └─ Webhooks          /webhooks/{provedor}  token/assinatura do provedor           │
│  MySQL/MariaDB: tenants, users(tenant_id), assinaturas, webhook_eventos,            │
│                 auditoria, suas tabelas (tenant_id)                                 │
│  Cron (1 por minuto) → schedule:run → fila "database", trials, carência, expurgo   │
└────────────────────────────────────────────────────────────────────────────────────┘
         └── backup diário e arquivos fiscais → storage externo (S3, R2, Backblaze)
```

## Stack recomendada

| Peça | Escolha | Por quê |
| --- | --- | --- |
| Framework | Laravel 13 (PHP ≥ 8.3) | Roda em qualquer cPanel com PHP 8.3 |
| Banco | MySQL 8 / MariaDB 10.6+ | É o que o cPanel tem |
| Isolamento | Trait `PertenceAoTenant` + `TenantScope` (exemplos) | Sem dependência; MySQL não tem RLS |
| Papéis | `spatie/laravel-permission` (com *teams* = tenant) ou coluna `papel` simples | Papéis por cliente |
| Super Admin | Filament 4 (painel em `/admin`) | CRUD de clientes pronto, roda em PHP puro |
| Fila | `QUEUE_CONNECTION=database` + cron | Não há processo contínuo |
| Cache e sessão | `database` ou `file` | Sem Redis no cPanel comum |
| E-mail | SMTP da hospedagem para pouco volume; serviço transacional (Resend, Amazon SES, Brevo) para produção | Entregabilidade |
| Arquivos | Disco local para o comum; S3/R2 para fiscal e backups | Imutabilidade e espaço |

## Alternativa: `stancl/tenancy`

Pacote completo de multi-tenancy para Laravel. Use o modo **single database** (trait `BelongsToTenant`). A versão atual exige PHP ≥ 8.4: confira se o seu cPanel oferece.

## Sistema em Node

Só se o cPanel tiver **Setup Node.js App** (Phusion Passenger, comum em hospedagens com CloudLinux). As equivalências: Express ou Fastify; Prisma ou Drizzle com MySQL; middleware que pega o `tenant_id` da sessão; um *wrapper* de consulta que injeta o filtro (a skill `saas-multi-tenant` de `davila7/claude-code-templates` explica o padrão; ignore a parte de RLS, que é do Postgres); cron do cPanel chamando um script para a fila. Next.js é pesado para hospedagem compartilhada: prefira VPS.
