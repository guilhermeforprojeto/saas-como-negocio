<p align="center"><img src="cover.png" alt="SaaS on cPanel" width="100%"></p>

# SaaS on cPanel

**Turn your system into a SaaS running on regular cPanel shared hosting, without Docker.** Each company gets its own data (`tenant_id`), login, plans, billing (Pix, boleto or card) that unlocks access automatically after payment, a Super Admin panel, and Brazilian data-protection (LGPD) compliance.

🇧🇷 [Leia em português](README.md)

## How to use

Open your project in Claude Code, Cursor or Codex and say:

```text
Turn this system into a SaaS running on my cPanel host, without Docker, following https://github.com/guilhermeforprojeto/saas-no-cpanel
```

The AI follows [AGENTS.md](AGENTS.md): 10 phases, one at a time, waiting for your OK.

### Or install the skill (Claude Code)

```bash
git clone https://github.com/guilhermeforprojeto/saas-no-cpanel
cd saas-no-cpanel
bash instalar.sh          # Windows: powershell -ExecutionPolicy Bypass -File instalar.ps1
```

Then, in your project: `/transformar-em-saas`.

## Phases

Diagnosis → tenants (`tenant_id` with isolation tests) → users and roles → plans and limits → billing (Asaas, Mercado Pago or Stripe, validated webhooks) → Super Admin (`/admin`, Filament) → operations (trial, dunning, grace period, cancellation) → compliance → cPanel deploy (Git, cron, backups) → security review with [seguranca-com-ia](https://github.com/guilhermeforprojeto/seguranca-com-ia).

## Why Laravel

Popular SaaS boilerplates rely on Postgres, MongoDB, always-on Node or Docker; none of that runs on regular cPanel. PHP and MySQL are on every cPanel host, and cron replaces the worker. Comparison in [docs/boilerplates-e-skills.md](docs/boilerplates-e-skills.md) (Portuguese).

## Laravel examples

[exemplos/laravel/](exemplos/laravel/): fail-closed `tenant_id` scope, migration that converts an existing single-customer system without data loss, tenant and plan middleware, idempotent Asaas webhook, append-only protocol table, isolation test, `.cpanel.yml` and cron.

> **Examples to adapt.** Every PHP file passes `php -l`, but they were not run inside a Laravel project. Run `php artisan test` after copying them.

Docs are in Portuguese; the AI reads them in any language.

## Disclaimer

Not legal or accounting advice. Confirm retention periods and legal bases in [COMPLIANCE.md](COMPLIANCE.md) with your accountant and lawyer.

## Credits

[borghei/Claude-Skills](https://github.com/borghei/Claude-Skills), [davila7/claude-code-templates](https://github.com/davila7/claude-code-templates), [affaan-m/ECC](https://github.com/affaan-m/ECC), [wasp-lang/open-saas](https://github.com/wasp-lang/open-saas), [ixartz/SaaS-Boilerplate](https://github.com/ixartz/SaaS-Boilerplate), [metavert-io/lastsaas](https://github.com/metavert-io/lastsaas).

## License

[CC BY 4.0](LICENSE).
