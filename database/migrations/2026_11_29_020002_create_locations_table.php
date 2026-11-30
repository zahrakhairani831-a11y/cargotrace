<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // UN/LOCODE or IATA, e.g. IDTPP (Tanjung Priok), NLRTM (Rotterdam), SGSIN (Singapore)
            $table->string('name');
            $table->string('city');
            $table->string('country_code', 5); // ISO alpha-2, e.g. ID, NL, SG, US, AU
            $table->string('country_name');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('timezone', 50)->default('UTC');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
