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
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('cab_id')->nullable()->after('tour_id')->constrained('cabs')->nullOnDelete();
            $table->foreignId('hotel_id')->nullable()->after('cab_id')->constrained('hotels')->nullOnDelete();
            $table->decimal('cab_addon_price', 10, 2)->default(0)->after('total_price');
            $table->decimal('hotel_addon_price', 10, 2)->default(0)->after('cab_addon_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hotel_id');
            $table->dropConstrainedForeignId('cab_id');
            $table->dropColumn(['cab_addon_price', 'hotel_addon_price']);
        });
    }
};
