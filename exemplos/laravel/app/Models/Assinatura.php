<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Sem PertenceAoTenant: é atualizada pelo webhook, que não tem usuário logado. */
class Assinatura extends Model
{
    protected $fillable = ['tenant_id', 'provedor', 'provedor_cliente_id', 'provedor_assinatura_id', 'plano', 'status', 'proximo_vencimento'];

    protected function casts(): array
    {
        return ['proximo_vencimento' => 'date'];
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
