<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scenario_configs', function (Blueprint $table) {
            $table->id();
            $table->string('scenario_key', 20)->unique(); // 'SCENARIO_A', 'SCENARIO_B', 'SCENARIO_C'
            $table->string('name'); // e.g. "Scenario A: Southeast Asia -> Europe"
            $table->string('route_code', 50); // e.g. "SEA-EUR"
            $table->string('route_description');
            $table->unsignedInteger('delay_threshold_hours'); // 12, 18, 24
            $table->string('primary_exception'); // CUSTOMS_HOLD, WEATHER_DELAY, DOCUMENTATION_ISSUE
            $table->string('target_kpi'); // On-Time Delivery Rate, Average Delay Duration, Exception Resolution Time
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scenario_configs');
    }
};
