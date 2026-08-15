<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Community features: forum threads, comment threads on each content type,
 * event RSVPs and direct messaging.
 *
 * Legacy nested replies under "news_comments/{id}/replies". Relationally that
 * becomes a self-referencing parent_id on the same table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum', function (Blueprint $table) {
            $table->id();
            $table->string('forumName');
            $table->longText('forumDescription')->nullable();
            $table->unsignedBigInteger('alumniId');
            $table->string('createdAt')->nullable();
            $table->unsignedInteger('heart_count')->default(0);
            $table->json('liked_by')->nullable();
            $table->timestamps();

            $table->foreign('alumniId')->references('id')->on('alumni')->cascadeOnDelete();
        });

        // Same shape for every commentable type, differing only in the owner column.
        $commentTable = function (string $table, string $ownerColumn, string $ownerTable) {
            Schema::create($table, function (Blueprint $t) use ($ownerColumn, $ownerTable, $table) {
                $t->id();
                $t->unsignedBigInteger($ownerColumn);
                $t->unsignedBigInteger('alumni_id');
                $t->longText('comment');
                $t->string('date_commented')->nullable();
                $t->string('date_replied')->nullable();
                $t->unsignedInteger('heart_count')->default(0);
                $t->json('liked_by')->nullable();
                // Null for a top-level comment, set for a reply.
                $t->unsignedBigInteger('parent_id')->nullable();
                $t->timestamps();

                $t->foreign($ownerColumn)->references('id')->on($ownerTable)->cascadeOnDelete();
                $t->foreign('alumni_id')->references('id')->on('alumni')->cascadeOnDelete();
                $t->foreign('parent_id')->references('id')->on($table)->cascadeOnDelete();
            });
        };

        $commentTable('news_comments', 'news_id', 'news');
        $commentTable('event_comments', 'event_id', 'event');
        $commentTable('job_comments', 'job_id', 'job');
        $commentTable('forum_comments', 'forum_id', 'forum');

        Schema::create('event_participation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('alumni_id');
            $table->string('participation')->nullable();
            $table->timestamps();

            $table->foreign('event_id')->references('id')->on('event')->cascadeOnDelete();
            $table->foreign('alumni_id')->references('id')->on('alumni')->cascadeOnDelete();
            $table->unique(['event_id', 'alumni_id']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('senderId');
            $table->unsignedBigInteger('receiverId');
            $table->longText('content');
            $table->string('timestamp')->nullable();
            // 0 = unread, 1 = read. Kept as the legacy integer flag.
            $table->boolean('message_active')->default(false);
            $table->timestamps();

            $table->foreign('senderId')->references('id')->on('alumni')->cascadeOnDelete();
            $table->foreign('receiverId')->references('id')->on('alumni')->cascadeOnDelete();
            $table->index(['senderId', 'receiverId']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('event_participation');
        Schema::dropIfExists('forum_comments');
        Schema::dropIfExists('job_comments');
        Schema::dropIfExists('event_comments');
        Schema::dropIfExists('news_comments');
        Schema::dropIfExists('forum');
    }
};
