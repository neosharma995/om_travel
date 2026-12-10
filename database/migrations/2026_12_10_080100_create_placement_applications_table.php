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
        Schema::create('placement_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_job_id')->nullable()->constrained('placement_jobs')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('application_code', 32)->unique();
            $table->string('full_name', 120);
            $table->string('email', 160);
            $table->string('phone', 40);
            $table->string('city', 120)->nullable();
            $table->string('qualification', 140);
            $table->string('institution', 160)->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable();
            $table->string('experience_years', 60)->nullable();
            $table->string('current_role', 120)->nullable();
            $table->string('skills', 500)->nullable();
            $table->string('portfolio_url', 300)->nullable();
            $table->string('linkedin_url', 300)->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('resume_path', 500);
            $table->string('resume_original_name', 255);
            $table->unsignedInteger('resume_size')->default(0);
            $table->string('status', 40)->default('submitted');
            $table->dateTime('interview_at')->nullable();
            $table->string('interview_mode', 100)->nullable();
            $table->string('placed_company', 140)->nullable();
            $table->string('placed_package', 100)->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('email');
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placement_applications');
    }
};
