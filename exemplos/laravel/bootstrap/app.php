<?php

use App\Http\Middleware\DefinirTenant;
use App\Http\Middleware\ExigirPlano;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'tenant' => DefinirTenant::class,
            'plano' => ExigirPlano::class,
        ]);

        // IMPORTANTE: o cliente precisa estar definido ANTES do route model binding
        // (/pedidos/{pedido}). Sem isto, o binding roda primeiro, o TenantScope não
        // acha cliente e todo registro dá 404. A lista padrão do Laravel já põe a
        // autenticação antes do SubstituteBindings; isto encaixa o DefinirTenant entre os dois.
        $middleware->prependToPriorityList(before: SubstituteBindings::class, prepend: DefinirTenant::class);

        // Webhooks de pagamento vêm de fora, sem token CSRF: a autenticação deles é o
        // token/assinatura do provedor, conferido no controller.
        $middleware->validateCsrfTokens(except: ['webhooks/*']);

        // Atrás do proxy da hospedagem ou do Cloudflare, para o IP real chegar ao app
        // (e à auditoria). Restrinja aos IPs do proxy se souber quais são.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );
    })->create();
