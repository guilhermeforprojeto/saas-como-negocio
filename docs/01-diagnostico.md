# 1. Diagnóstico

Antes de mexer em qualquer coisa, a IA preenche esta ficha no projeto do usuário (em `docs/SAAS-DIAGNOSTICO.md`). Metade das respostas vem do código; a outra metade, do cPanel.

## Do sistema

| Pergunta | Como descobrir |
| --- | --- |
| Linguagem e framework | `composer.json`, `package.json` |
| Banco e versão | `.env` (`DB_CONNECTION`), migrations |
| Tabelas que guardam dados de cliente | Migrations e models: vão ganhar `tenant_id` |
| Tabelas globais (iguais para todos) | Ex.: cidades, NCM, planos: **não** ganham `tenant_id` |
| Como é o login hoje | `config/auth.php`, rotas |
| Arquivos enviados pelos usuários | `storage/`, `config/filesystems.php` |
| Jobs, filas, tarefas agendadas | `app/Jobs`, `routes/console.php`, `app/Console` |
| Integrações externas (e-mail, WhatsApp, APIs) | `.env`, `config/services.php` |

## Do cPanel (o usuário confere ou a IA pede um print)

| Item | Onde ver | Mínimo para este roteiro |
| --- | --- | --- |
| Versão do PHP | MultiPHP Manager | 8.3 (Laravel 13) |
| Extensões PHP | Select PHP Version → Extensions | `pdo_mysql`, `mbstring`, `openssl`, `intl`, `bcmath`, `fileinfo`, `sodium` |
| MySQL ou MariaDB | phpMyAdmin → aba "Servidor" ou `SELECT VERSION();` | MySQL 8 ou MariaDB 10.6+ |
| Cron | Advanced → Cron Jobs | Precisa permitir "a cada minuto" |
| Terminal ou SSH | Advanced → Terminal | Muito recomendado (Composer, artisan) |
| Composer | `composer -V` no Terminal | Se não houver, rodar localmente e subir `vendor/` |
| Git Version Control | Files → Git Version Control | Para deploy com `.cpanel.yml` |
| Domínio e SSL | Domains / SSL/TLS Status | Document root apontável para `/public`; AutoSSL ativo |
| Limites do plano | Painel lateral do cPanel (Statistics) | Memória, processos, inodes, espaço |
| Setup Node.js App | Software → Setup Node.js App | Só se o sistema for Node |

## Sinais de que cPanel não basta

- Processos que precisam rodar o tempo todo (WebSocket, worker contínuo, filas pesadas de vídeo/IA).
- Mais do que algumas centenas de clientes ativos ao mesmo tempo num plano compartilhado.
- Exigência de isolamento físico por cliente (banco separado por contrato).

Nesses casos o roteiro continua valendo, mas a hospedagem muda para VPS; nada do código precisa ser refeito.
