# 5. Painel de Super Admin

O painel onde **você** vê e gerencia todos os clientes. Separado da área do cliente, em `/admin`.

## Com Filament

1. Instale o Filament 4 (`composer require filament/filament` e `php artisan filament:install --panels`; siga a doc oficial da versão).
2. No model `User`, implemente `FilamentUser` e libere só quem tem `super_admin = true`:

   ```php
   public function canAccessPanel(\Filament\Panel $panel): bool
   {
       return $this->super_admin === true;
   }
   ```

3. Crie os recursos: **Clientes** (tenants: nome, plano, status, trial, carência, `legal_hold`), **Assinaturas**, **Webhooks recebidos** (só leitura) e **Auditoria** (só leitura).
4. Nos recursos que mostram dados dos clientes, use `withoutGlobalScope(TenantScope::class)` de propósito, e só ali.

## Ações do painel

| Ação | Regra |
| --- | --- |
| Mudar plano ou status | Registra na `auditoria` quem, quando, de quanto para quanto |
| Estender trial ou carência | Idem |
| Entrar como o cliente (*impersonate*) | Só com motivo escrito; registra início e fim na `auditoria`; aviso visível na tela enquanto durar; nunca dá acesso ao cofre de certificados |
| Ligar `legal_hold` | Bloqueia expurgo; exige motivo |
| Exportar dados do cliente | Gera o pacote de portabilidade (veja `COMPLIANCE.md`) |
| Excluir cliente | Não existe botão direto: só o fluxo cancelamento → quarentena → expurgo |

## Métricas mínimas

Clientes por status, MRR (soma das assinaturas ativas), trials que terminam nos próximos 7 dias, inadimplentes, cancelamentos do mês e webhooks com falha.

## Segurança

- 2FA para o Super Admin.
- Rota `/admin` pode ficar atrás de restrição de IP no cPanel (IP Blocker / `.htaccess`) se você acessa de lugares fixos.
- Nenhum Super Admin criado por cadastro público: só por comando (`php artisan tinker` ou um comando próprio).
