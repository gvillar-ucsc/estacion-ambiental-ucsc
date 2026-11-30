<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hourly_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('metric_id')->constrained()->onDelete('cascade');
            $table->integer('hour_start'); // Unix timestamp exacto del inicio de la hora
            $table->float('avg_value');
            $table->float('min_value');
            $table->float('max_value');
            $table->float('std_dev')->nullable(); // Desviación estándar (null si samples < 2)
            $table->integer('samples'); // Cantidad de lecturas reales en esa hora

            // Índice único para evitar duplicar horas si el comando corre más de una vez
            $table->unique(['metric_id', 'hour_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hourly_readings');
    }
};