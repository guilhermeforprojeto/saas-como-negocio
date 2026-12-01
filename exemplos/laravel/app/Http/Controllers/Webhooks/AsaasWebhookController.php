<?php

namespace App\Http\Controllers\Webhooks;

use App\Models\Assinatura;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Webhook do Asaas.
 *
 * - O Asaas não assina o corpo: ele manda no header "asaas-access-token" o token
 *   que você escolheu ao criar o webhook (32 a 255 caracteres). Guarde em
 *   ASAAS_WEBHOOK_TOKEN no .env (config/services.php → services.asaas.webhook_token).
 * - Idempotência: o mesmo evento pode chegar mais de uma vez; a tabela
 *   webhook_eventos tem índice único (provedor, evento_id).
 * - O acesso do cliente muda pelo estado salvo aqui, nunca pelo retorno do navegador.
 *
 * Rota (fora do grupo 'web' para não exigir CSRF), em routes/api.php:
 *     Route::post('/webhooks/asaas', AsaasWebhookController::class);
 */
class AsaasWebhookController
{
    private const STATUS_POR_EVENTO = [
        'PAYMENT_CONFIRMED' => 'ativa',
        'PAYMENT_RECEIVED' => 'ativa',
        'PAYMENT_OVERDUE' => 'inadimplente',
        'SUBSCRIPTION_INACTIVATED' => 'suspensa',
        'SUBSCRIPTION_DELETED' => 'cancelada',
    ];

    /** Eventos que exigem olhar humano: são gravados e avisados, sem mudar o acesso sozinhos. */
    private const REVISAR = ['PAYMENT_REFUNDED', 'PAYMENT_PARTIALLY_REFUNDED', 'PAYMENT_CHARGEBACK_REQUESTED', 'PAYMENT_CHARGEBACK_DISPUTE'];

    public function __invoke(Request $request): JsonResponse
    {
        $esperado = (string) config('services.asaas.webhook_token');
        $recebido = (string) $request->header('asaas-access-token', '');

        // Falha fechada: sem token configurado, nada é aceito.
        if ($esperado === '' || ! hash_equals($esperado, $recebido)) {
            return response()->json(['erro' => 'nao_autorizado'], 401);
        }

        $eventoId = (string) $request->input('id');
        $tipo = (string) $request->input('event');

        if ($eventoId === '' || $tipo === '') {
            return response()->json(['erro' => 'evento_invalido'], 422);
        }

        try {
            DB::table('webhook_eventos')->insert([
                'provedor' => 'asaas',
                'evento_id' => $eventoId,
                'tipo' => $tipo,
                'payload' => $request->getContent(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (QueryException) {
            // Já recebido antes: responde 200 para o Asaas não reenviar.
            return response()->json(['ok' => true, 'duplicado' => true]);
        }

        if (in_array($tipo, self::REVISAR, true)) {
            Log::warning('Asaas: reembolso ou chargeback para revisar', ['evento' => $eventoId, 'tipo' => $tipo]);
        }

        $novoStatus = self::STATUS_POR_EVENTO[$tipo] ?? null;
        $assinaturaId = $request->input('payment.subscription') ?? $request->input('subscription.id');

        if ($novoStatus && $assinaturaId) {
            DB::transaction(function () use ($assinaturaId, $novoStatus, $eventoId) {
                $assinatura = Assinatura::where('provedor', 'asaas')
                    ->where('provedor_assinatura_id', $assinaturaId)
                    ->lockForUpdate()
                    ->first();

                if (! $assinatura) {
                    Log::warning('Webhook Asaas para assinatura desconhecida', ['assinatura' => $assinaturaId, 'evento' => $eventoId]);

                    return;
                }

                $assinatura->update(['status' => $novoStatus]);
                $assinatura->tenant->update([
                    'status' => $novoStatus,
                    'carencia_ate' => $novoStatus === 'inadimplente' ? now()->addDays(config('planos.carencia_dias', 7)) : null,
                ]);
            });
        }

        DB::table('webhook_eventos')
            ->where('provedor', 'asaas')->where('evento_id', $eventoId)
            ->update(['processado_em' => now()]);

        return response()->json(['ok' => true]);
    }
}
