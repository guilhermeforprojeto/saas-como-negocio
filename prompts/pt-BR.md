# Prompts prontos

## Começar

```text
Transforme este sistema em SaaS rodando no meu cPanel, sem Docker, seguindo https://github.com/guilhermeforprojeto/saas-no-cpanel. Comece pelo diagnóstico e espere meu ok a cada fase.
```

## Só uma parte

```text
Siga https://github.com/guilhermeforprojeto/saas-no-cpanel e faça só a fase 1 (tenant_id e isolamento entre clientes), com testes.
```

```text
Siga https://github.com/guilhermeforprojeto/saas-no-cpanel/blob/main/docs/04-planos-e-cobranca.md e ligue a cobrança com Asaas no sandbox, com webhook validado e idempotente.
```

```text
Aplique o https://github.com/guilhermeforprojeto/saas-no-cpanel/blob/main/COMPLIANCE.md neste sistema e me mostre o checklist marcado.
```

## Conferir

```text
Revise se algum dado de um cliente pode vazar para outro neste projeto (consultas sem Eloquent, jobs, cache, arquivos, exports). Use o docs/03-multi-tenant.md de https://github.com/guilhermeforprojeto/saas-no-cpanel como base.
```
