<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metric_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('scope')->index(); // 'connection' | 'dht11' (extensible a futuros sensores)
            $table->string('message_id');     // RFC Message-ID para responder en el mismo hilo
            $table->timestamp('triggered_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metric_alerts');
    }
};