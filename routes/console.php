<?php

use App\Http\Controllers\ResponsibleController;
use App\Models\Reading;
use App\Models\User;
use App\Services\StationAlertService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Revisa cada minuto si el ESP32 dejó de enviar lecturas por más de 5 minutos (300 s)
Schedule::call(function () {
    $lastSeen = Cache::get('connection_last_seen') ?? Reading::max('recorded_at');
    $secondsOffline = $lastSeen ? (now()->timestamp - (int) $lastSeen) : 9999;

    if ($secondsOffline > 300) {
        app(StationAlertService::class)->evaluate(coneccion: false);
    }
})->everyMinute()->name('check-station-connection')->withoutOverlapping();

// Elimina invitaciones pendientes que superaron las 72 horas definidas en ResponsibleController
Schedule::call(function () {
    User::whereNotNull('invitation_token')
        ->whereNull('password')
        ->where('updated_at', '<', now()->subHours(ResponsibleController::INVITATION_EXPIRATION_HOURS))
        ->delete();
})->everyFiveMinutes()->name('purge-expired-invitations')->withoutOverlapping();

// Consolida lecturas mayores a 7 días en promedios horarios y limpia la tabla readings
Schedule::command('readings:aggregate --days=7')
    ->dailyAt('03:00')
    ->withoutOverlapping();