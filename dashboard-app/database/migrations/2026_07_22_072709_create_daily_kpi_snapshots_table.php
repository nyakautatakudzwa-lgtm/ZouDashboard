<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_kpi_snapshots', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->integer('overall_score');
            $table->string('risk_level');
            $table->integer('open_incidents');
            $table->string('compliance_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_kpi_snapshots');
    }
};
