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
        Schema::create('placement_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('company_name', 140);
            $table->string('department', 100);
            $table->string('job_type', 40)->default('full-time');
            $table->string('work_mode', 40)->default('on-site');
            $table->string('location', 140);
            $table->string('salary_package', 100)->nullable();
            $table->string('experience_level', 80)->nullable();
            $table->string('eligibility', 255)->nullable();
            $table->unsignedSmallInteger('openings_count')->default(1);
            $table->json('skills')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description');
            $table->text('responsibilities')->nullable();
            $table->date('deadline')->nullable();
            $table->string('status', 30)->default('open');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['status', 'is_featured', 'sort_order']);
            $table->index('department');
            $table->index('deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placement_jobs');
    }
};
