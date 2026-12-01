<?php

namespace Tests\Feature;

use App\Models\Pedido; // troque por um model seu que usa PertenceAoTenant
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantAtual;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * O teste mais importante de um SaaS: um cliente nunca vê nem altera dado de outro.
 * Rode antes de cada deploy:  php artisan test --filter=IsolamentoEntreClientes
 */
class IsolamentoEntreClientesTest extends TestCase
{
    use RefreshDatabase;

    private function criarCliente(string $nome): array
    {
        $tenant = Tenant::create(['nome' => $nome, 'slug' => str($nome)->slug(), 'status' => 'ativa', 'plano' => 'pro']);
        $usuario = User::factory()->create(['tenant_id' => $tenant->id, 'papel' => 'dono']);

        return [$tenant, $usuario];
    }

    public function test_consulta_so_traz_dados_do_cliente_atual(): void
    {
        [$a] = $this->criarCliente('Empresa A');
        [$b] = $this->criarCliente('Empresa B');
        $atual = app(TenantAtual::class);

        $atual->comoTenant($a, fn () => Pedido::create(['descricao' => 'Pedido de A']));
        $atual->comoTenant($b, fn () => Pedido::create(['descricao' => 'Pedido de B']));

        $atual->comoTenant($a, function () {
            $this->assertSame(['Pedido de A'], Pedido::pluck('descricao')->all());
        });
    }

    public function test_sem_cliente_definido_nao_traz_nada(): void
    {
        [$a] = $this->criarCliente('Empresa A');
        app(TenantAtual::class)->comoTenant($a, fn () => Pedido::create(['descricao' => 'Pedido de A']));

        $this->assertSame(0, Pedido::count());
    }

    public function test_usuario_de_a_nao_abre_registro_de_b_pela_rota(): void
    {
        [, $usuarioA] = $this->criarCliente('Empresa A');
        [$b] = $this->criarCliente('Empresa B');
        $pedidoDeB = app(TenantAtual::class)->comoTenant($b, fn () => Pedido::create(['descricao' => 'Segredo de B']));

        // Troque pela rota real do seu sistema.
        $this->actingAs($usuarioA)
            ->get("/pedidos/{$pedidoDeB->id}")
            ->assertNotFound();
    }

    public function test_nao_grava_em_nome_de_outro_cliente(): void
    {
        [$a] = $this->criarCliente('Empresa A');
        [$b] = $this->criarCliente('Empresa B');

        $this->expectException(\LogicException::class);

        app(TenantAtual::class)->comoTenant($a, fn () => Pedido::create(['descricao' => 'x', 'tenant_id' => $b->id]));
    }
}
