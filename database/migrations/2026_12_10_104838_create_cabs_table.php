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
        Schema::create('cabs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->string('category', 50)->default('suv');
            $table->string('transmission', 30)->default('manual');
            $table->string('fuel_type', 30)->default('diesel');
            $table->unsignedTinyInteger('seats')->default(4);
            $table->unsignedTinyInteger('luggage_capacity')->default(3);
            $table->boolean('has_ac')->default(true);
            $table->boolean('driver_included')->default(true);
            $table->decimal('price_per_day', 10, 2);
            $table->decimal('price_per_km', 8, 2)->nullable();
            $table->string('base_location', 140);
            $table->json('features')->nullable();
            $table->text('description')->nullable();
            $table->string('image', 500)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'is_featured', 'sort_order']);
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabs');
    }
};
