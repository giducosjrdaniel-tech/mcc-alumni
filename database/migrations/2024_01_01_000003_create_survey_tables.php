<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Survey builder: a survey_set holds questions, alumni submit answers,
 * and survey_log records who has completed which survey.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_set', function (Blueprint $table) {
            $table->id();
            $table->string('survey_title');
            $table->longText('survey_desc')->nullable();
            // Legacy stored the invited batch/course selections as JSON strings.
            $table->json('survey_batch')->nullable();
            $table->json('survey_courses')->nullable();
            $table->string('survey_start')->nullable();
            $table->string('survey_end')->nullable();
            $table->string('surveys_created')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            // Choices for radio/checkbox/select questions.
            $table->json('frm_option')->nullable();
            $table->string('type')->default('text');
            $table->unsignedBigInteger('survey_set_unique_id');
            $table->string('date_create')->nullable();
            $table->timestamps();

            $table->foreign('survey_set_unique_id')->references('id')->on('survey_set')->cascadeOnDelete();
        });

        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('survey_id');
            $table->unsignedBigInteger('alumni_id');
            $table->unsignedBigInteger('question_id');
            $table->longText('answer')->nullable();
            $table->string('date_created')->nullable();
            $table->timestamps();

            $table->foreign('survey_id')->references('id')->on('survey_set')->cascadeOnDelete();
            $table->foreign('alumni_id')->references('id')->on('alumni')->cascadeOnDelete();
            $table->foreign('question_id')->references('id')->on('questions')->cascadeOnDelete();
        });

        Schema::create('survey_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('alumni_id');
            $table->unsignedBigInteger('survey_id');
            $table->string('completion_date')->nullable();
            $table->string('status')->default('done');
            $table->timestamps();

            $table->foreign('alumni_id')->references('id')->on('alumni')->cascadeOnDelete();
            $table->foreign('survey_id')->references('id')->on('survey_set')->cascadeOnDelete();
            $table->unique(['alumni_id', 'survey_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_log');
        Schema::dropIfExists('answers');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('survey_set');
    }
};
