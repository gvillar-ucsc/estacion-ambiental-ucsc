<?php
use App\Models\Reading;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

// 1. Guardas tus lecturas normalmente...
// Reading::insert($nuevasLecturas);

// 2. Tomas la fecha/hora del último registro recibido (o de $nuevasLecturas)
$ultimoTimestamp = end($nuevasLecturas)['recorded_at'];
$fechaRegistro = Carbon::createFromTimestamp($ultimoTimestamp);

// 3. Verificas si ya son las 03:00 AM o más tarde, y si aún no se ejecutó hoy
$hoy = $fechaRegistro->toDateString(); // Ej: "2026-11-24"

if ($fechaRegistro->hour >= 3 && Cache::get('last_aggregation_date') !== $hoy) {
    // Marcamos inmediatamente que hoy ya se ejecutó para evitar que dos peticiones simultáneas lo lancen doble
    Cache::put('last_aggregation_date', $hoy, now()->addDays(2));

    // Ejecutamos el comando de resumen en segundo plano o directamente
    Artisan::call('readings:aggregate');
}