<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('endpoints', function (Blueprint $table) {
            $table->id();
            $table->string('hostname');
            $table->string('ip_address')->nullable();
            $table->string('os')->nullable();
            $table->string('status');
            $table->string('av_status');
            $table->string('edr_status');
            $table->boolean('disk_encryption')->default(false);
            $table->timestamp('last_seen')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('endpoints');
    }
};
