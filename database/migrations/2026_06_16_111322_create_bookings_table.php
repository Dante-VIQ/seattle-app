<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_reference', 20)->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->text('pickup_location');
            $table->text('dropoff_location');
            $table->dateTime('pickup_datetime');
            $table->string('service_type');      // e.g., airport_transfer, hourly
            $table->string('vehicle_type');      // e.g., sedan, suv, van
            $table->string('status')->default('pending');   // pending, confirmed, in_progress, completed, cancelled
            $table->text('notes')->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
