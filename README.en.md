<p align="center"><img src="cover.png" alt="SaaS as a business" width="100%"></p>

# SaaS as a business

**What a system needs to become a real subscription product**, in any language and on any host: the business behind it, isolated customers, roles by department, versioned modules and plans with per-customer exceptions, billing with dunning and annual price adjustment, a platform admin panel, sales, deliverable communication, and Brazilian compliance (LGPD, Marco Civil). The AI walks through the phases with you, on the system you already have.

🇧🇷 [Leia em português](README.md)

> This repository used to be `saas-no-cpanel`, with Laravel code for cPanel hosting. It now covers SaaS as a business, language-agnostic; cPanel is one hosting option, with real-world lessons, in [docs/09-hospedagem.md](docs/09-hospedagem.md).

## How to use

```text
Turn this system into a SaaS following https://github.com/guilhermeforprojeto/saas-como-negocio
```

Claude Code skill: `bash instalar.sh` (Windows: `instalar.ps1`), then `/transformar-em-saas`.

## Phases

Business → diagnosis → multi-tenancy (`tenant_id`, automatic filtering, isolation tests) → users and roles (platform team by department, member profiles, external contacts) → modules and plans (catalog in the database, plan versions, per-customer overrides, negotiated prices with expiry, 80% usage alerts) → billing (validated webhooks, dunning, annual adjustment, proration) → platform panel (department switcher, per-environment identity, install badge, support-mode banner, light/dark theme) → sales (pipeline, online proposal acceptance, referrals, churn risk, cost and margin per customer) → communication (notification center, service vs. marketing, SPF/DKIM/DMARC, official WhatsApp API) → compliance → hosting (including real cPanel lessons and a VPS move with rollback plan) → security review.

Docs are in Portuguese; the AI reads them in any language. Not legal, accounting or financial advice.

## License

[CC BY 4.0](LICENSE).
