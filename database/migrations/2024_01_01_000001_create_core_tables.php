<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Core identity and taxonomy tables.
 *
 * Table names deliberately match the legacy native-PHP application so an
 * existing mcc_alumni database keeps working without a data migration.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->id();
            $table->string('user')->unique();
            $table->string('password');
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('image_url')->nullable();
            $table->string('phone')->nullable();
            // Legacy stored these as string flags; kept boolean-ish for clarity.
            $table->boolean('lockscreen')->default(false);
            $table->boolean('toggle_sidebar')->default(false);
            $table->boolean('mfa')->default(false);
            $table->string('token')->nullable();
            $table->string('token_url')->nullable();
            $table->timestamp('notification_timestamp')->nullable();
            $table->timestamp('created_on')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('batch_yr', function (Blueprint $table) {
            $table->id();
            $table->string('batch_yrs')->unique();
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('department_name');
            $table->timestamps();
        });

        Schema::create('course', function (Blueprint $table) {
            $table->id();
            $table->string('course_name');
            $table->string('courCode')->nullable();
            $table->string('department')->nullable();
            $table->timestamps();
        });

        Schema::create('category', function (Blueprint $table) {
            $table->id();
            $table->string('category_name');
            $table->timestamps();
        });

        Schema::create('alumni', function (Blueprint $table) {
            $table->id();

            // Identity
            $table->string('firstname');
            $table->string('lastname');
            $table->string('middlename')->nullable();
            $table->string('auxiliaryname')->nullable();
            $table->date('birthdate')->nullable();
            $table->string('civilstatus')->nullable();
            $table->string('gender')->nullable();

            // Address
            $table->string('addressline1')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('contactnumber')->nullable();

            // Account
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->string('studentid')->nullable();

            // Academic — legacy stored the row id of course/batch_yr as a string.
            $table->string('course')->nullable();
            $table->string('batch')->nullable();

            // Employment
            $table->string('work_status')->nullable();
            $table->string('work_classification')->nullable();
            $table->string('field_of_work')->nullable();
            $table->string('company')->nullable();
            $table->string('position')->nullable();

            // Profile
            $table->string('image_url')->nullable();
            $table->string('cover_photo')->nullable();
            $table->text('bio')->nullable();

            // State flags
            $table->boolean('forms_completed')->default(false);
            $table->boolean('verified')->default(false);
            $table->boolean('email_verified')->default(false);

            // Verification / recovery
            $table->string('otp_code', 10)->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->string('reset_token_hash')->nullable();
            $table->timestamp('reset_token_expires_at')->nullable();
            $table->string('verification_token')->nullable();

            $table->timestamp('notification_check')->nullable();
            $table->rememberToken();
            $table->timestamps();
            // Legacy moved rows into a deleted_alumni mirror table; soft deletes
            // give the same archive/restore/purge behaviour in one table.
            $table->softDeletes();

            $table->index('batch');
            $table->index('course');
            $table->index('work_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
        Schema::dropIfExists('category');
        Schema::dropIfExists('course');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('batch_yr');
        Schema::dropIfExists('admin');
    }
};
