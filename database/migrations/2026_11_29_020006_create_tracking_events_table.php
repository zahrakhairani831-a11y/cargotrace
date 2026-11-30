<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            
            $table->string('event_type', 50); // DEPARTURE, ARRIVAL, IN_TRANSIT, CUSTOMS_CHECK, DISPATCHED, DELIVERED, EXCEPTION_EVENT
            $table->string('status_applied', 30); // CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED
            $table->dateTime('event_time')->index();
            
            $table->string('location_name');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            
            $table->text('description');
            $table->enum('source', ['OPERATOR_MANUAL', 'CARRIER_API', 'SYSTEM_RULE'])->default('OPERATOR_MANUAL');
            $table->foreignId('created_by_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            
            // Index for chronological timeline query
            $table->index(['shipment_id', 'event_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
