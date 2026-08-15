<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Operational tables: audit log, visitor counter, contact inbox and notifications.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->nullable();
            $table->string('timestamp')->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->string('username')->nullable();
            $table->string('browser')->nullable();
            $table->string('device')->nullable();
            // e.g. login_attempt, create, update, delete, restore
            $table->string('type')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->text('details')->nullable();
            $table->timestamps();

            $table->index('type');
        });

        Schema::create('track_visitors', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->unsignedBigInteger('count')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_query', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('subject')->nullable();
            $table->longText('message')->nullable();
            $table->string('date')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('notification_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('alumni_id')->nullable();
            // Which content produced the notification.
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->foreign('alumni_id')->references('id')->on('alumni')->cascadeOnDelete();
            $table->index(['alumni_id', 'is_read']);
        });

        Schema::create('blocked_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->unique();
            $table->string('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('notification_log');
        Schema::dropIfExists('contact_query');
        Schema::dropIfExists('track_visitors');
        Schema::dropIfExists('logs');
    }
};
