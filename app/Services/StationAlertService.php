<?php

namespace App\Services;

use App\Mail\StationAlertMail;
use App\Models\MetricAlert;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StationAlertService
{
    // Cantidad de lecturas consecutivas requeridas para confirmar falla o recuperación del sensor
    private const FAIL_THRESHOLD = 2;
    private const RECOVERY_THRESHOLD = 2;

    /**
     * Evalúa el estado de conexión del ESP32 y las lecturas del DHT11.
     */
    public function evaluate(bool $coneccion, ?float $temperatura = null, ?float $humedad = null): void
    {
        // 1. Evaluar conexión general con el nodo ESP32
        $this->handleState(
            scope: 'connection',
            isFailing: ! $coneccion,
            failStreakRequired: 1,
            recoveryStreakRequired: 1,
            title: 'Pérdida de conexión con el nodo ESP32',
            failDetail: 'La estación dejó de enviar datos al servidor (posible corte de energía, caída de Wi-Fi o desconexión del microcontrolador).',
            recoveryDetail: 'Se ha restablecido la comunicación con el nodo ESP32.'
        );

        // Si no hay conexión con el ESP32, no evaluamos sensores individuales
        if (! $coneccion) {
            return;
        }

        // 2. Evaluar señal del sensor DHT11 (falla si temperatura o humedad llegan en null)
        $dht11Failing = is_null($temperatura) || is_null($humedad);

        $this->handleState(
            scope: 'dht11',
            isFailing: $dht11Failing,
            failStreakRequired: self::FAIL_THRESHOLD,
            recoveryStreakRequired: self::RECOVERY_THRESHOLD,
            title: 'Fallo de señal en sensor DHT11 (Temperatura / Humedad)',
            failDetail: 'El nodo ESP32 sigue conectado, pero el sensor DHT11 no emite lecturas válidas (revisar cable de señal en D4 o alimentación 3V3).',
            recoveryDetail: "El sensor DHT11 volvió a emitir lecturas válidas (Temperatura: {$temperatura} °C | Humedad: {$humedad}%)."
        );
    }

    /**
     * Controla el ciclo cerrado: 1 alerta de apertura -> bloqueo -> 1 respuesta de cierre.
     */
    private function handleState(
        string $scope,
        bool $isFailing,
        int $failStreakRequired,
        int $recoveryStreakRequired,
        string $title,
        string $failDetail,
        string $recoveryDetail
    ): void {
        $openAlert = MetricAlert::where('scope', $scope)
            ->whereNull('resolved_at')
            ->first();

        $failKey = "alert_streak_fail_{$scope}";
        $okKey   = "alert_streak_ok_{$scope}";

        if ($isFailing) {
            Cache::forget($okKey);

            // Si ya existe una alerta abierta sin responder, no hacemos nada (bloqueo estricto)
            if ($openAlert) {
                return;
            }

            $failStreak = ((int) Cache::get($failKey, 0)) + 1;
            Cache::put($failKey, $failStreak, 3600);

            if ($failStreak >= $failStreakRequired) {
                $msgId = "<{$scope}-" . time() . '@it.ucsc.cl>';

                MetricAlert::create([
                    'scope'        => $scope,
                    'message_id'   => $msgId,
                    'triggered_at' => now(),
                ]);

                Cache::forget($failKey);
                $this->dispatchEmails($title, $failDetail, false, $msgId);
            }
        } else {
            Cache::forget($failKey);

            // Si no hay ninguna alerta abierta, el sistema está normal
            if (! $openAlert) {
                return;
            }

            $okStreak = ((int) Cache::get($okKey, 0)) + 1;
            Cache::put($okKey, $okStreak, 3600);

            if ($okStreak >= $recoveryStreakRequired) {
                $openAlert->update(['resolved_at' => now()]);
                Cache::forget($okKey);

                $this->dispatchEmails($title, $recoveryDetail, true, $openAlert->message_id);
            }
        }
    }

    /**
     * Envía el correo únicamente a cuentas activas, registradas y con alertas encendidas.
     */
    private function dispatchEmails(string $title, string $detail, bool $isResolved, string $msgId): void
    {
        $recipients = User::where('is_active', true)
            ->where('receive_alerts', true)
            ->whereNotNull('password')
            ->pluck('email');

        if ($recipients->isEmpty()) {
            Log::warning("StationAlertService: Alerta '{$title}' sin destinatarios activos con contraseña y receive_alerts=true.");
            return;
        }

        foreach ($recipients as $email) {
            Mail::to($email)->send(
                new StationAlertMail($title, $detail, $isResolved, $msgId)
            );
        }
    }
}