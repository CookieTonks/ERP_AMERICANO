<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Recordatorio de partidos del día siguiente — todos los días a las 8:00 AM
Schedule::command('partidos:notificar-manana')->dailyAt('08:00');

// Recordatorio de pagos que vencen en 7 días — todos los días a las 8:00 AM
Schedule::command('pagos:notificar-proximos')->dailyAt('08:00');
