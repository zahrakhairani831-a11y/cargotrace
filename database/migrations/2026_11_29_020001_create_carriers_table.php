<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carriers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // e.g. MAERSK, DHL, ONE, MSC, CMA-CGM
            $table->string('name');
            $table->enum('mode', ['OCEAN', 'AIR', 'LAND', 'MULTIMODAL'])->default('OCEAN');
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('tracking_url_template')->nullable(); // e.g. https://carrier.com/track/{tracking_number}
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carriers');
    }
};
