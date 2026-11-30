<?php

namespace App\Console\Commands;

use App\Models\HourlyReading;
use App\Models\Reading;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AggregateHourlyReadings extends Command
{
    protected $signature = 'readings:aggregate {--days=7 : Días de lecturas crudas a conservar}';
    protected $description = 'Consolida lecturas antiguas en promedios horarios y purga los datos crudos';

    public function handle(): int
    {
        $daysToKeep = max(1, (int) $this->option('days'));
        $cutoffTimestamp = now()->subDays($daysToKeep)->startOfHour()->timestamp;

        // Verificar cuál es la lectura más antigua para procesar día por día sin saturar RAM
        $oldestTimestamp = Reading::where('recorded_at', '<', $cutoffTimestamp)->min('recorded_at');

        if ($oldestTimestamp === null) {
            $this->info('No hay lecturas antiguas pendientes por resumir.');
            return self::SUCCESS;
        }

        $totalBlocks = 0;
        $totalDeleted = 0;

        // Iteramos en ventanas de 24 horas (86400s) hasta alcanzar el límite de corte
        $windowStart = intdiv((int) $oldestTimestamp, 3600) * 3600;

        while ($windowStart < $cutoffTimestamp) {
            $windowEnd = min($windowStart + 86400, $cutoffTimestamp);

            $chunk = DB::table('readings')
                ->select(['metric_id', 'value', 'recorded_at'])
                ->where('recorded_at', '>=', $windowStart)
                ->where('recorded_at', '<', $windowEnd)
                ->get();

            if ($chunk->isNotEmpty()) {
                $grouped = $chunk->groupBy(function ($reading) {
                    $hourStart = intdiv((int) $reading->recorded_at, 3600) * 3600;
                    return $reading->metric_id . '_' . $hourStart;
                });

                $rowsToUpsert = [];

                foreach ($grouped as $group) {
                    $first = $group->first();
                    $hourStart = intdiv((int) $first->recorded_at, 3600) * 3600;
                    $values = $group->pluck('value');
                    $count = $values->count();
                    $avg = $values->avg();

                    $stdDev = null;
                    if ($count > 1) {
                        $variance = $values->reduce(
                            fn ($carry, $val) => $carry + (($val - $avg) ** 2),
                            0.0
                        ) / ($count - 1);
                        $stdDev = round(sqrt($variance), 4);
                    }

                    $rowsToUpsert[] = [
                        'metric_id'  => $first->metric_id,
                        'hour_start' => $hourStart,
                        'avg_value'  => round($avg, 4),
                        'min_value'  => $values->min(),
                        'max_value'  => $values->max(),
                        'std_dev'    => $stdDev,
                        'samples'    => $count,
                    ];
                }

                DB::transaction(function () use ($rowsToUpsert, $windowStart, $windowEnd, &$totalDeleted) {
                    // Inserción masiva respetando el índice único ['metric_id', 'hour_start']
                    foreach (array_chunk($rowsToUpsert, 500) as $batch) {
                        DB::table('hourly_readings')->upsert(
                            $batch,
                            ['metric_id', 'hour_start'],
                            ['avg_value', 'min_value', 'max_value', 'std_dev', 'samples']
                        );
                    }

                    $totalDeleted += DB::table('readings')
                        ->where('recorded_at', '>=', $windowStart)
                        ->where('recorded_at', '<', $windowEnd)
                        ->delete();
                });

                $totalBlocks += count($rowsToUpsert);
            }

            $windowStart = $windowEnd;
        }

        // Opcional: liberar espacio en el archivo SQLite tras borrar miles de filas
        if ($totalDeleted > 0 && DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA incremental_vacuum;');
        }

        $this->info("Se consolidaron {$totalBlocks} bloques horarios y se limpiaron {$totalDeleted} lecturas crudas.");
        return self::SUCCESS;
    }
}