<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Publishable content: news, events, jobs, gallery albums and the mobile app build feed.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('news_title');
            $table->string('news_author')->nullable();
            $table->longText('news_description')->nullable();
            $table->string('image_url')->nullable();
            $table->string('news_created')->nullable();
            $table->unsignedInteger('heart_count')->default(0);
            $table->json('liked_by')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('event', function (Blueprint $table) {
            $table->id();
            $table->string('event_title');
            $table->string('event_venue')->nullable();
            $table->string('event_date')->nullable();
            $table->string('event_author')->nullable();
            $table->longText('event_description')->nullable();
            $table->string('image_url')->nullable();
            // Legacy persisted these as JSON strings of selected batch/course ids.
            $table->json('event_invited')->nullable();
            $table->json('course_invited')->nullable();
            $table->string('event_created')->nullable();
            $table->unsignedInteger('heart_count')->default(0);
            $table->json('liked_by')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');
            $table->string('company_name')->nullable();
            $table->longText('job_description')->nullable();
            $table->longText('expertise_specification')->nullable();
            $table->longText('about_the_role')->nullable();
            $table->string('status')->default('Active');
            $table->string('work_time')->nullable();
            $table->string('location')->nullable();
            $table->string('salary_range')->nullable();
            $table->string('job_categories')->nullable();
            $table->string('image_path')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('job_created')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });

        Schema::create('gallery', function (Blueprint $table) {
            $table->id();
            $table->string('gallery_name');
            $table->string('image_url')->nullable();
            $table->string('user_id')->nullable();
            $table->boolean('delete_gallery')->default(false);
            $table->string('created_on')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('gallery_view', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gallery_id');
            $table->string('image_url')->nullable();
            $table->timestamps();

            $table->foreign('gallery_id')->references('id')->on('gallery')->cascadeOnDelete();
        });

        Schema::create('application', function (Blueprint $table) {
            $table->id();
            $table->string('version');
            $table->string('apk_file_path')->nullable();
            $table->string('timestamp')->nullable();
            $table->timestamps();
        });

        // Job seekers applying through the alumni portal.
        Schema::create('applicant', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id')->nullable();
            $table->string('id_number')->nullable();
            $table->string('fullname')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->string('admission')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->string('alumni_id')->nullable();
            $table->string('contact')->nullable();
            $table->string('dob')->nullable();
            $table->string('year_graduated')->nullable();
            $table->string('program_graduated')->nullable();
            $table->string('address')->nullable();
            $table->string('sex')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicant');
        Schema::dropIfExists('application');
        Schema::dropIfExists('gallery_view');
        Schema::dropIfExists('gallery');
        Schema::dropIfExists('job');
        Schema::dropIfExists('event');
        Schema::dropIfExists('news');
    }
};
