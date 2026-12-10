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
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->string('name', 160);
            $table->string('slug', 180)->unique();
            $table->string('property_type', 50)->default('resort');
            $table->unsignedTinyInteger('star_rating')->default(4);
            $table->string('location', 140);
            $table->string('room_type', 120)->default('Deluxe Mountain View Room');
            $table->decimal('price_per_night', 10, 2);
            $table->unsignedTinyInteger('max_guests_per_room')->default(3);
            $table->json('amenities')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description');
            $table->string('check_in_time', 40)->default('1:00 PM');
            $table->string('check_out_time', 40)->default('11:00 AM');
            $table->string('image', 500)->nullable();
            $table->decimal('rating', 2, 1)->default(4.8);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'is_featured', 'sort_order']);
            $table->index('property_type');
            $table->index('star_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
