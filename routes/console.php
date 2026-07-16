<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('alerts:check')->hourly();

// Purge les réservations de stock orphelines (paniers gros abandonnés) hors heures.
Schedule::command('stock:reset-reservations')->dailyAt('03:00');
