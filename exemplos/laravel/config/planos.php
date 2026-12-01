<?php

/*
 * Planos, recursos e limites. O código consulta só isto: mudar um plano
 * é editar este arquivo, não espalhar "if" pelo sistema.
 *
 * - recursos: liberados pelo middleware 'plano:<recurso>'
 * - limites: conferidos no código antes de criar (ex.: usuários, empresas)
 * - provedor_plano_id: o id do plano/valor no Asaas, Mercado Pago ou Stripe
 */
return [
    'trial_dias' => 14,
    'carencia_dias' => 7,

    'planos' => [
        'gratis' => [
            'nome' => 'Grátis',
            'preco_centavos' => 0,
            'recursos' => ['cadastros'],
            'limites' => ['usuarios' => 1, 'registros' => 100],
        ],
        'basico' => [
            'nome' => 'Básico',
            'preco_centavos' => 4990,
            'recursos' => ['cadastros', 'relatorios', 'exportacao'],
            'limites' => ['usuarios' => 3, 'registros' => 5000],
            'provedor_plano_id' => env('PLANO_BASICO_ID'),
        ],
        'pro' => [
            'nome' => 'Pro',
            'preco_centavos' => 14990,
            'recursos' => ['cadastros', 'relatorios', 'exportacao', 'api', 'integracoes'],
            'limites' => ['usuarios' => 20, 'registros' => null],
            'provedor_plano_id' => env('PLANO_PRO_ID'),
        ],
    ],
];
