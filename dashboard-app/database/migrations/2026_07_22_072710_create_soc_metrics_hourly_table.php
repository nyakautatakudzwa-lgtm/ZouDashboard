<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soc_metrics_hourly', function (Blueprint $table) {
            $table->id();
            $table->timestamp('hour');
            $table->integer('events_collected');
            $table->integer('alerts_investigated');
            $table->decimal('false_positive_rate', 5, 2)->default(0);
            $table->integer('escalated_incidents');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soc_metrics_hourly');
    }
};
