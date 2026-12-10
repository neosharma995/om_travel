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
        Schema::create('hotel_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('booking_code', 32)->unique();
            $table->string('customer_name', 120);
            $table->string('customer_email', 160);
            $table->string('customer_phone', 40);
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->unsignedSmallInteger('nights_count')->default(1);
            $table->unsignedTinyInteger('rooms_count')->default(1);
            $table->unsignedTinyInteger('guests_count')->default(2);
            $table->string('meal_plan', 40)->default('breakfast_included');
            $table->decimal('total_price', 10, 2);
            $table->text('special_requests')->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('room_allocation', 120)->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index(['user_id', 'status']);
            $table->index('check_in_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_bookings');
    }
};
