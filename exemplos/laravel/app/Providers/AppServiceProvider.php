<?php

namespace App\Providers;

use App\Support\TenantAtual;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // "scoped": uma instância por requisição e por job da fila. Nunca "singleton",
        // senão o cliente de uma requisição vaza para a próxima.
        $this->app->scoped(TenantAtual::class);
    }

    public function boot(): void
    {
        //
    }
}
