# 6. Deploy no cPanel, sem Docker

## Estrutura de pastas

```
/home/USUARIO/
├── app/                ← código (fora da pasta pública)
│   ├── public/         ← o domínio aponta para cá
│   ├── storage/
│   └── .env
└── public_html/        ← não usado pelo SaaS (ou é o site institucional)
```

Aponte o domínio ou subdomínio para `/home/USUARIO/app/public` em **Domains → Manage → Document Root**. Se a hospedagem não deixar mudar, a alternativa é um link simbólico de `public_html` para `app/public` (pelo Terminal).

## Primeira vez

1. **PHP:** MultiPHP Manager → 8.3 ou mais para o domínio.
2. **Banco:** MySQL Databases → criar banco, usuário e dar todas as permissões.
3. **Código:** Git Version Control → Create → clonar o repositório para `/home/USUARIO/repositorio`.
4. **`.env`:** criar em `/home/USUARIO/app/.env` (nunca no Git) com `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dados do banco, `QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `SESSION_DRIVER=database`, chaves do provedor de pagamento e `ASAAS_WEBHOOK_TOKEN`.
5. **Deploy:** com o `.cpanel.yml` na raiz do repositório (exemplo em `exemplos/laravel/.cpanel.yml`), clique em **Deploy HEAD Commit**. Ele copia para `app/`, roda `composer install`, `migrate --force` e `optimize`.
6. **Chave:** no Terminal, `cd ~/app && php artisan key:generate` (só na primeira vez) e `php artisan storage:link`.
7. **Cron:** Cron Jobs → a cada minuto → linha de `exemplos/laravel/crontab.txt`.
8. **SSL:** SSL/TLS Status → AutoSSL no domínio.
9. **Super Admin:** criar pelo Terminal.

## Deploys seguintes

`git push` para o repositório do cPanel (push deployment) ou **Update from Remote** + **Deploy HEAD Commit** (pull deployment). O `.cpanel.yml` põe o sistema em manutenção, migra e volta.

## Sem Terminal e sem Composer no servidor

Rode `composer install --no-dev --optimize-autoloader` na sua máquina, compacte o projeto **com** `vendor/`, envie pelo Gerenciador de Arquivos e extraia em `app/`. Migrations por uma rota protegida de uso único é gambiarra: prefira pedir Terminal à hospedagem.

## Backup

- cPanel → Backup: download semanal manual não basta.
- Automático: `spatie/laravel-backup` agendado no `routes/console.php`, enviando banco + `storage/app` para S3, R2 ou Backblaze.
- **Teste a restauração** uma vez por mês num subdomínio de homologação.

## Homologação

Crie `homolog.seudominio.com.br` apontando para uma segunda pasta (`app-homolog/`) com banco próprio e as chaves de **sandbox** do provedor de pagamento. Todo deploy passa por ela antes.

## Antes de abrir para clientes

Revisão de segurança no modo SaaS:

```text
Revise a segurança deste projeto seguindo https://github.com/guilhermeforprojeto/seguranca-com-ia com foco em isolamento entre clientes.
```
