<?php

use Illuminate\Support\Facades\Schedule;

/*
 * No cPanel não existe processo rodando o tempo todo. Um único cron por minuto
 * chama "php artisan schedule:run" (veja crontab.txt), e daqui saem a fila e as
 * rotinas diárias.
 */

// Fila: processa o que houver e sai antes do próximo minuto.
// Use QUEUE_CONNECTION=database no .env.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
    ->everyMinute()
    ->withoutOverlapping();

// Rotinas do SaaS (crie estes comandos no seu projeto):
Schedule::command('saas:vencer-trials')->dailyAt('03:00');      // trial acabou → gratis ou suspensa
Schedule::command('saas:aplicar-carencia')->dailyAt('03:10');   // inadimplente além da carência → suspensa
Schedule::command('saas:expurgar-cancelados')->dailyAt('03:20'); // fim da quarentena e sem legal_hold → expurgo
Schedule::command('backup:run')->dailyAt('02:00');              // se usar spatie/laravel-backup
