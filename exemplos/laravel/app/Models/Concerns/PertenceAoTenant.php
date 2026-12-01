<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Support\TenantAtual;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Use em todo model que guarda dados de um cliente:
 *
 *     class Pedido extends Model
 *     {
 *         use PertenceAoTenant;
 *     }
 */
trait PertenceAoTenant
{
    public static function bootPertenceAoTenant(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            $atual = app(TenantAtual::class)->idOuFalha();

            if ($model->tenant_id === null) {
                $model->tenant_id = $atual;
            } elseif ((int) $model->tenant_id !== $atual) {
                // Ninguém grava dado em nome de outro cliente pela tela comum.
                throw new \LogicException('tenant_id diferente do cliente atual.');
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('tenant_id')) {
                throw new \LogicException('Não é permitido mover um registro para outro cliente.');
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
