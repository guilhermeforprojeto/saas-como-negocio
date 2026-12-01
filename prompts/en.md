# Ready-made prompts

## Start

```text
Turn this system into a SaaS running on my cPanel host, without Docker, following https://github.com/guilhermeforprojeto/saas-no-cpanel. Start with the diagnosis and wait for my OK after each phase.
```

## One part only

```text
Follow https://github.com/guilhermeforprojeto/saas-no-cpanel and do only phase 1 (tenant_id and isolation between customers), with tests.
```

```text
Follow https://github.com/guilhermeforprojeto/saas-no-cpanel/blob/main/docs/04-planos-e-cobranca.md and wire up billing with Asaas in sandbox, with a validated, idempotent webhook.
```

## Check

```text
Check whether any customer's data can leak to another in this project (raw queries, jobs, cache, files, exports). Use docs/03-multi-tenant.md from https://github.com/guilhermeforprojeto/saas-no-cpanel as the reference.
```
