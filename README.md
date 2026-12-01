<p align="center"><img src="cover.png" alt="SaaS no cPanel" width="100%"></p>

# SaaS no cPanel

**Transforme o seu sistema em SaaS rodando numa hospedagem cPanel comum, sem Docker.** Cada empresa com os próprios dados (`tenant_id`), login, planos, cobrança por Pix, boleto ou cartão que libera o acesso sozinha depois do pagamento, painel de Super Admin e LGPD.

🇺🇸 [Read in English](README.en.md)

## Como usar

Abra o seu projeto no Claude Code, Cursor ou Codex e diga:

```text
Transforme este sistema em SaaS rodando no meu cPanel, sem Docker, seguindo https://github.com/guilhermeforprojeto/saas-no-cpanel
```

A IA segue o [AGENTS.md](AGENTS.md): 10 fases, uma de cada vez, esperando o seu "ok".

### Ou instale a skill (Claude Code)

```bash
git clone https://github.com/guilhermeforprojeto/saas-no-cpanel
cd saas-no-cpanel
bash instalar.sh          # Windows: powershell -ExecutionPolicy Bypass -File instalar.ps1
```

Depois, no projeto: `/transformar-em-saas`.

## O que vem junto

| Fase | O que a IA faz |
| --- | --- |
| 0 Diagnóstico | Confere o sistema e o cPanel (PHP, MySQL, cron, Terminal) |
| 1 Clientes | `tenant_id` em toda tabela, sem perder dado, com teste de isolamento |
| 2 Usuários | Dono, admin e membro; cadastro de empresa nova; convite |
| 3 Planos | Recursos e limites por plano; tela de "faça upgrade" |
| 4 Cobrança | Asaas, Mercado Pago ou Stripe com webhook validado |
| 5 Super Admin | Painel `/admin` com seus clientes, planos e auditoria |
| 6 Operação | Trial, inadimplência, carência, cancelamento, reembolso |
| 7 Conformidade | LGPD, retenção fiscal, logs com IP e porta, exportação e expurgo |
| 8 Deploy | Git do cPanel, cron, backup, homologação |
| 9 Segurança | Revisão com [seguranca-com-ia](https://github.com/guilhermeforprojeto/seguranca-com-ia) |

## Por que Laravel

Os boilerplates famosos de SaaS usam Postgres, MongoDB, Node rodando o tempo todo ou Docker: nenhum roda num cPanel comum. PHP e MySQL estão em todo cPanel, e o cron faz o papel do worker. Comparação completa em [docs/boilerplates-e-skills.md](docs/boilerplates-e-skills.md). Se o seu sistema for em outra linguagem, o roteiro vale do mesmo jeito.

## Documentação

1. [Diagnóstico](docs/01-diagnostico.md)
2. [Arquitetura](docs/02-arquitetura.md)
3. [Multi-tenant](docs/03-multi-tenant.md)
4. [Planos e cobrança](docs/04-planos-e-cobranca.md)
5. [Super Admin](docs/05-super-admin.md)
6. [Deploy no cPanel](docs/06-deploy-cpanel.md)
7. [Conformidade legal e LGPD](COMPLIANCE.md)

## Exemplos em Laravel

Em [exemplos/laravel/](exemplos/laravel/): isolamento por `tenant_id` que falha fechado, migration que converte o sistema atual sem perder dados, middleware de cliente e de plano, webhook do Asaas idempotente, tabela de protocolo que não aceita edição, teste de isolamento, `.cpanel.yml` e cron.

> **Exemplos para adaptar.** A sintaxe de todos os arquivos PHP foi conferida (`php -l`), mas eles não foram rodados dentro de um projeto Laravel. Depois de copiar para o seu projeto, rode `php artisan test`.

## Aviso

Isto não é consultoria jurídica nem contábil. Prazos de retenção e bases legais do [COMPLIANCE.md](COMPLIANCE.md) precisam ser confirmados com o seu contador e o seu advogado.

## Créditos e referências

- [borghei/Claude-Skills](https://github.com/borghei/Claude-Skills) (`saas-scaffolder`), [davila7/claude-code-templates](https://github.com/davila7/claude-code-templates) (`saas-multi-tenant`), [affaan-m/ECC](https://github.com/affaan-m/ECC) (`customer-billing-ops`)
- [wasp-lang/open-saas](https://github.com/wasp-lang/open-saas), [ixartz/SaaS-Boilerplate](https://github.com/ixartz/SaaS-Boilerplate), [metavert-io/lastsaas](https://github.com/metavert-io/lastsaas)
- Documentação oficial de [Laravel](https://laravel.com/docs), [Filament](https://filamentphp.com/docs), [Asaas](https://docs.asaas.com), [Mercado Pago](https://www.mercadopago.com.br/developers) e [cPanel](https://docs.cpanel.net)

## Outros repositórios da série

- [seguranca-com-ia](https://github.com/guilhermeforprojeto/seguranca-com-ia): revisão de segurança antes de abrir para clientes
- [valide-antes-de-programar](https://github.com/guilhermeforprojeto/valide-antes-de-programar): validar a ideia antes de construir
- [design-para-sistema-web](https://github.com/guilhermeforprojeto/design-para-sistema-web): painel limpo e consistente
- [auto-update-pronto](https://github.com/guilhermeforprojeto/auto-update-pronto): atualização automática de apps

## Licença

[CC BY 4.0](LICENSE): use, adapte e venda o seu SaaS; só cite este repositório.
