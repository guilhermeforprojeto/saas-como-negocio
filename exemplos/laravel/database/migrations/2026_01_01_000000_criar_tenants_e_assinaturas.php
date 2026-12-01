<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('slug')->unique();
            $table->string('documento', 20)->nullable();           // CNPJ/CPF
            $table->string('plano', 30)->default('gratis');
            // trial | ativa | inadimplente | suspensa | cancelada | quarentena | expurgada
            $table->string('status', 20)->default('trial')->index();
            $table->timestamp('trial_ate')->nullable();
            $table->timestamp('carencia_ate')->nullable();
            $table->timestamp('cancelada_em')->nullable();
            $table->boolean('legal_hold')->default(false);         // trava de litígio: impede expurgo
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->restrictOnDelete();
            $table->string('papel', 20)->default('membro')->after('tenant_id');   // dono | admin | membro
            $table->boolean('super_admin')->default(false)->after('papel');      // só você, dono do SaaS
            $table->index(['tenant_id', 'papel']);
        });

        Schema::create('assinaturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->string('provedor', 20);                          // asaas | mercadopago | stripe
            $table->string('provedor_cliente_id')->nullable();
            $table->string('provedor_assinatura_id')->nullable();
            $table->string('plano', 30);
            $table->string('status', 20)->default('pendente');
            $table->date('proximo_vencimento')->nullable();
            $table->timestamps();
            $table->unique(['provedor', 'provedor_assinatura_id']);
        });

        Schema::create('webhook_eventos', function (Blueprint $table) {
            $table->id();
            $table->string('provedor', 20);
            $table->string('evento_id');
            $table->string('tipo', 80);
            $table->longText('payload');                             // corpo bruto, para auditoria
            $table->timestamp('processado_em')->nullable();
            $table->timestamps();
            $table->unique(['provedor', 'evento_id']);               // idempotência
        });

        Schema::create('auditoria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('acao', 80);                              // login, impersonate, exportacao…
            $table->json('detalhes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->unsignedInteger('porta')->nullable();            // porta lógica de origem, quando o proxy repassa
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['tenant_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria');
        Schema::dropIfExists('webhook_eventos');
        Schema::dropIfExists('assinaturas');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tenant_id');
            $table->dropColumn(['papel', 'super_admin']);
        });
        Schema::dropIfExists('tenants');
    }
};
