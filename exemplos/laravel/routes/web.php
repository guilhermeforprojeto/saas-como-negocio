<?php

use App\Http\Controllers\Webhooks\AsaasWebhookController;
use Illuminate\Support\Facades\Route;

// Webhooks: sem login e sem CSRF (excluído em bootstrap/app.php); autenticados pelo token do provedor.
Route::post('/webhooks/asaas', AsaasWebhookController::class)->name('webhooks.asaas');

// Área do cliente: login + cliente definido. Tudo aqui dentro é filtrado por tenant_id.
Route::middleware(['auth', 'tenant'])->group(function () {
    // Route::resource('pedidos', PedidoController::class);
    // Route::get('/relatorios', RelatorioController::class)->middleware('plano:relatorios');
    // Route::get('/assinatura', [AssinaturaController::class, 'mostrar'])->name('assinatura.mostrar');
});

// Super Admin: painel separado (Filament em /admin), sem o middleware 'tenant'.
// O acesso é limitado a users.super_admin = true no FilamentUser::canAccessPanel().
