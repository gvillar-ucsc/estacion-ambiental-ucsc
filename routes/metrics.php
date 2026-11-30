<?php

use App\Services\StationAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. INGESTA ÚNICA DEL ESP32 (Caché 15s + Persistencia en SQLite sin nulos)
// =========================================================================
Route::post('/metrics/ingest', function (Request $request) {
    $expectedKey = config('services.telemetry.api_key');
    $providedKey = $request->header('X-API-KEY');

    if (empty($expectedKey) || !hash_equals((string) $expectedKey, (string) $providedKey)) {
        return response()->json(['status' => 'unauthorized'], 401);
    }

    $now = now()->timestamp;

    // Marca de tiempo de conexión del nodo ESP32
    Cache::put('connection_last_seen', $now, 86400);

    $validated = $request->validate([
        'temperature' => ['nullable', 'numeric', 'between:-40,85'],
        'humidity'    => ['nullable', 'numeric', 'between:0,100'],
        'mpp'         => ['nullable', 'numeric', 'min:0'],
    ]);

    $temp = isset($validated['temperature']) && $validated['temperature'] !== null
        ? (float) $validated['temperature']
        : null;
    $hum  = isset($validated['humidity']) && $validated['humidity'] !== null
        ? (float) $validated['humidity']
        : null;

    // Obtener/cachear los IDs de la tabla `metrics`
    $metricIds = Cache::rememberForever('metrics_catalog_ids', function () {
        $names = ['temperature', 'humidity', 'mpp', 'thom_index'];
        $map = [];

        foreach ($names as $name) {
            $id = DB::table('metrics')->where('name', $name)->value('id');
            if (!$id) {
                $id = DB::table('metrics')->insertGetId(['name' => $name]);
            }
            $map[$name] = $id;
        }

        return $map;
    });

    $rowsToInsert = [];

    // Solo guarda en caché y SQLite las métricas que NO vienen nulas
    foreach (['temperature', 'humidity', 'mpp'] as $metric) {
        if (array_key_exists($metric, $validated) && $validated[$metric] !== null) {
            $val = (float) $validated[$metric];

            Cache::put("metric_{$metric}", [
                'value' => $val,
                'at'    => $now,
            ], 3600);

            $rowsToInsert[] = [
                'metric_id'   => $metricIds[$metric],
                'value'       => $val,
                'recorded_at' => $now,
            ];
        }
    }

    // Si temperatura y humedad son válidas, calcular e insertar `thom_index`
    if ($temp !== null && $hum !== null) {
        $thomRounded = round($temp - (0.55 - 0.0055 * $hum) * ($temp - 14.5), 1);

        $rowsToInsert[] = [
            'metric_id'   => $metricIds['thom_index'],
            'value'       => $thomRounded,
            'recorded_at' => $now,
        ];
    }

    // Inserción única en SQLite (si todo llegó null, $rowsToInsert está vacío y no toca la BD)
    if (!empty($rowsToInsert)) {
        DB::table('readings')->insert($rowsToInsert);
    }

    // Evalúa alertas después de responder al ESP32 (incluyendo conteo de lecturas null en caché)
    dispatch(function () use ($temp, $hum) {
        app(StationAlertService::class)->evaluate(
            coneccion: true,
            temperatura: $temp,
            humedad: $hum
        );
    })->afterResponse();

    return response()->json([
        'status'   => 'ok',
        'inserted' => count($rowsToInsert),
    ]);
});

// =========================================================================
// 2. LECTURAS PARA EL DASHBOARD PÚBLICO (Evalúa ventana de 15 segundos)
// =========================================================================
Route::get('/metrics/connection', function () {
    $lastSeen = Cache::get('connection_last_seen');

    return response()->json([
        'metric' => 'connection',
        'online' => $lastSeen !== null && (now()->timestamp - $lastSeen) <= 15,
    ]);
});

Route::get('/metrics/temperature', function () {
    $data = Cache::get('metric_temperature');
    $active = $data !== null && (now()->timestamp - $data['at']) <= 15;

    return response()->json([
        'metric' => 'temperature',
        'value'  => $data['value'] ?? 0,
        'active' => $active,
    ]);
});

Route::get('/metrics/humidity', function () {
    $data = Cache::get('metric_humidity');
    $active = $data !== null && (now()->timestamp - $data['at']) <= 15;

    return response()->json([
        'metric' => 'humidity',
        'value'  => $data['value'] ?? 0,
        'active' => $active,
    ]);
});

Route::get('/metrics/mpp', function () {
    $data = Cache::get('metric_mpp');
    $active = $data !== null && (now()->timestamp - $data['at']) <= 15;

    return response()->json([
        'metric' => 'mpp',
        'value'  => $data['value'] ?? 0,
        'active' => $active,
    ]);
});

Route::get('/metrics/thom', function () {
    $now  = now()->timestamp;
    $temp = Cache::get('metric_temperature');
    $hum  = Cache::get('metric_humidity');

    $tempActive = $temp !== null && ($now - $temp['at']) <= 15;
    $humActive  = $hum !== null && ($now - $hum['at']) <= 15;
    $isActive   = $tempActive && $humActive;

    $t = (float) ($temp['value'] ?? 0);
    $h = (float) ($hum['value'] ?? 0);

    $thomRounded = round($t - (0.55 - 0.0055 * $h) * ($t - 14.5), 1);

    $comfortLevel = match (true) {
        $thomRounded < 21 => 'Confortable',
        $thomRounded < 24 => 'Ligera incomodidad',
        $thomRounded < 27 => 'Incomodidad moderada',
        $thomRounded < 29 => 'Alta incomodidad',
        default           => 'Estrés térmico severo',
    };

    return response()->json([
        'metric' => 'thom_index',
        'value'  => $thomRounded,
        'label'  => $comfortLevel,
        'active' => $isActive,
    ]);
});