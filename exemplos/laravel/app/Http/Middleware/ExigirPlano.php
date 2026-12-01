<?php

namespace App\Http\Middleware;

use App\Support\TenantAtual;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Libera uma rota só para planos que têm o recurso.
 *     Route::get('/relatorios', ...)->middleware('plano:relatorios');
 */
class ExigirPlano
{
    public function __construct(private TenantAtual $tenantAtual) {}

    public function handle(Request $request, Closure $next, string $recurso): Response
    {
        $plano = $this->tenantAtual->tenant()?->plano ?? 'gratis';
        $recursos = config("planos.planos.{$plano}.recursos", []);

        if (! in_array($recurso, $recursos, true)) {
            if ($request->expectsJson()) {
                return response()->json(['erro' => 'recurso_fora_do_plano', 'recurso' => $recurso], 402);
            }

            return redirect()->route('assinatura.mostrar')
                ->with('aviso', 'Este recurso está disponível em outro plano.');
        }

        return $next($request);
    }
}
