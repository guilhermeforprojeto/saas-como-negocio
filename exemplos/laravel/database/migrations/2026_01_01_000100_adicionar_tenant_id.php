<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Transforma o sistema que já existe (um cliente só) em multi-cliente
 * SEM apagar nada: cria o cliente "atual", amarra todos os dados nele e
 * só então torna tenant_id obrigatório.
 *
 * Antes de rodar em produção: BACKUP do banco (cPanel → Backup ou phpMyAdmin → Exportar).
 */
return new class extends Migration
{
    /** Troque pelas tabelas de dados do seu sistema (não inclua tenants, users, migrations, jobs…). */
    private array $tabelas = ['clientes', 'pedidos', 'produtos'];

    public function up(): void
    {
        $tenantId = DB::table('tenants')->insertGetId([
            'nome' => 'Cliente atual',
            'slug' => 'cliente-atual',
            'plano' => 'pro',
            'status' => 'ativa',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->whereNull('tenant_id')->update(['tenant_id' => $tenantId, 'papel' => 'dono']);

        foreach ($this->tabelas as $tabela) {
            Schema::table($tabela, function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
            });

            DB::table($tabela)->whereNull('tenant_id')->update(['tenant_id' => $tenantId]);

            Schema::table($tabela, function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable(false)->change();
                $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
                $table->index('tenant_id');
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tabelas as $tabela) {
            Schema::table($tabela, function (Blueprint $table) {
                $table->dropForeign(['tenant_id']);
                $table->dropIndex(['tenant_id']);
                $table->dropColumn('tenant_id');
            });
        }
    }
};
