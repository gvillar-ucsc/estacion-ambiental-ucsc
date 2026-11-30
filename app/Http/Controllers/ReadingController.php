<?php

namespace App\Http\Controllers;

use App\Models\Metric;
use App\Models\Reading;
use App\Services\StationAlertService;
use Illuminate\Http\Request;

class ReadingController extends Controller
{
    public function store(Request $request)
    {
        // Acepta 'temperatura'/'humedad' o 'temperature'/'humidity' según envíe el ESP32
        $rawTemp = $request->input('temperatura', $request->input('temperature'));
        $rawHum  = $request->input('humedad', $request->input('humidity'));

        $temp = is_numeric($rawTemp) ? (float) $rawTemp : null;
        $hum  = is_numeric($rawHum) ? (float) $rawHum : null;

        $now = time();

        // Guardar temperatura si llegó válida
        if (! is_null($temp)) {
            $tempMetric = Metric::where('code', 'temperature')
                ->orWhere('name', 'like', '%Temperatura%')
                ->first();

            if ($tempMetric) {
                Reading::create([
                    'metric_id'   => $tempMetric->id,
                    'value'       => $temp,
                    'recorded_at' => $now,
                ]);
            }
        }

        // Guardar humedad si llegó válida
        if (! is_null($hum)) {
            $humMetric = Metric::where('code', 'humidity')
                ->orWhere('name', 'like', '%Humedad%')
                ->first();

            if ($humMetric) {
                Reading::create([
                    'metric_id'   => $humMetric->id,
                    'value'       => $hum,
                    'recorded_at' => $now,
                ]);
            }
        }

        // Evalúa alertas después de responder 201 OK al ESP32 (no bloquea el microcontrolador)
        dispatch(function () use ($temp, $hum) {
            app(StationAlertService::class)->evaluate(
                coneccion: true,
                temperatura: $temp,
                humedad: $hum
            );
        })->afterResponse();

        return response()->json([
            'status'      => 'ok',
            'recorded_at' => $now,
        ], 201);
    }
}