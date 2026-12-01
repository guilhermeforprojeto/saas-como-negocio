<?php

namespace App\Models\Scopes;

use App\Support\TenantAtual;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Filtra toda consulta pelo cliente atual.
 *
 * Sem cliente definido, a consulta não devolve nada ("falha fechada"):
 * é melhor uma tela vazia do que mostrar dados de outra empresa.
 * O Super Admin consulta todos os clientes de propósito, com
 * Model::withoutGlobalScope(TenantScope::class), e registra log.
 */
class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $tenantId = app(TenantAtual::class)->id();

        if ($tenantId === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->where($model->qualifyColumn('tenant_id'), $tenantId);
    }
}
