<?php

namespace App\Http\Middleware;

use App\Support\TenantAtual;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Define o cliente a partir do usuário logado (nunca de um campo do formulário
 * ou da URL) e bloqueia clientes suspensos ou cancelados.
 *
 * Registro e prioridade (antes do route model binding): veja bootstrap/app.php.
 * Uso:  Route::middleware(['auth', 'tenant'])->group(...)
 */
class DefinirTenant
{
    public function __construct(private TenantAtual $tenantAtual) {}

    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();
        $tenant = $usuario?->tenant;

        if (! $tenant) {
            abort(403, 'Usuário sem empresa vinculada.');
        }

        $this->tenantAtual->definir($tenant);

        if (in_array($tenant->status, ['suspensa', 'cancelada'], true)
            && ! $request->routeIs('assinatura.*', 'exportacao.*', 'logout')) {
            return redirect()->route('assinatura.mostrar');
        }

        return $next($request);
    }
}
