<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Uma empresa cliente do SaaS. Esta tabela NÃO usa PertenceAoTenant:
 * ela é a lista de clientes, vista só pelo Super Admin.
 */
class Tenant extends Model
{
    protected $fillable = ['nome', 'slug', 'documento', 'plano', 'status', 'trial_ate', 'carencia_ate', 'legal_hold'];

    protected function casts(): array
    {
        return [
            'trial_ate' => 'datetime',
            'carencia_ate' => 'datetime',
            'legal_hold' => 'boolean',
        ];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function assinatura(): HasOne
    {
        return $this->hasOne(Assinatura::class)->latestOfMany();
    }

    public function temAcesso(): bool
    {
        return in_array($this->status, ['trial', 'ativa', 'inadimplente'], true);
    }
}
