<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('firewall_events', function (Blueprint $table) {
            $table->id();
            $table->string('source_ip');
            $table->string('destination_ip');
            $table->integer('port');
            $table->string('action');
            $table->string('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('firewall_events');
    }
};
