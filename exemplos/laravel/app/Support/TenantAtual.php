<?php

namespace App\Support;

use App\Models\Tenant;
use RuntimeException;

/**
 * Guarda o cliente (tenant) da requisição atual.
 *
 * Registre como "scoped" no AppServiceProvider, para não vazar entre requisições
 * nem entre jobs da fila:
 *
 *     $this->app->scoped(TenantAtual::class);
 */
class TenantAtual
{
    private ?Tenant $tenant = null;

    public function definir(?Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function tenant(): ?Tenant
    {
        return $this->tenant;
    }

    public function id(): ?int
    {
        return $this->tenant?->getKey();
    }

    public function idOuFalha(): int
    {
        return $this->id() ?? throw new RuntimeException('Nenhum cliente (tenant) definido para esta operação.');
    }

    /**
     * Roda um trecho como se fosse outro cliente e restaura o anterior.
     * Use em jobs, comandos e no painel de Super Admin (com log).
     */
    public function comoTenant(Tenant $tenant, callable $callback): mixed
    {
        $anterior = $this->tenant;
        $this->tenant = $tenant;

        try {
            return $callback();
        } finally {
            $this->tenant = $anterior;
        }
    }
}
