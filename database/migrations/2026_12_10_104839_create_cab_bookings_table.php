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
        Schema::create('cab_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cab_id')->constrained('cabs')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('booking_code', 32)->unique();
            $table->string('customer_name', 120);
            $table->string('customer_email', 160);
            $table->string('customer_phone', 40);
            $table->string('trip_type', 40)->default('round_trip');
            $table->string('pickup_location', 180);
            $table->string('dropoff_location', 180);
            $table->date('pickup_date');
            $table->date('return_date')->nullable();
            $table->string('pickup_time', 20)->nullable();
            $table->unsignedTinyInteger('passengers')->default(2);
            $table->unsignedSmallInteger('days_count')->default(1);
            $table->decimal('total_price', 10, 2);
            $table->text('special_requests')->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('assigned_driver_name', 120)->nullable();
            $table->string('assigned_driver_phone', 40)->nullable();
            $table->string('vehicle_number', 40)->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index(['user_id', 'status']);
            $table->index('pickup_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cab_bookings');
    }
};
