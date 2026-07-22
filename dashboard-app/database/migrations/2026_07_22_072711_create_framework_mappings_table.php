<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('metric_name');
            $table->string('iso_27001_control')->nullable();
            $table->string('nist_csf_category')->nullable();
            $table->string('cdpa_article')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_mappings');
    }
};
