<?php

namespace App\Support;

use App\Models\Comment;
use App\Models\Event;
use App\Models\EventComment;
use App\Models\Forum;
use App\Models\ForumComment;
use App\Models\Job;
use App\Models\JobComment;
use App\Models\News;
use App\Models\NewsComment;
use Illuminate\Database\Eloquent\Model;

/**
 * Maps the {type} route segment onto the content model, its comment model and
 * the foreign key that links them.
 */
class Commentables
{
    /** @var array<string, array{content: class-string<Model>, comment: class-string<Comment>, key: string}> */
    public const MAP = [
        'news' => ['content' => News::class, 'comment' => NewsComment::class, 'key' => 'news_id'],
        'event' => ['content' => Event::class, 'comment' => EventComment::class, 'key' => 'event_id'],
        'job' => ['content' => Job::class, 'comment' => JobComment::class, 'key' => 'job_id'],
        'forum' => ['content' => Forum::class, 'comment' => ForumComment::class, 'key' => 'forum_id'],
    ];

    /** @return array{content: class-string<Model>, comment: class-string<Comment>, key: string} */
    public static function resolve(string $type): array
    {
        abort_unless(isset(static::MAP[$type]), 404, "Unknown content type [{$type}].");

        return static::MAP[$type];
    }

    public static function content(string $type, int|string $id): Model
    {
        return static::resolve($type)['content']::findOrFail($id);
    }

    public static function comment(string $type, int|string $id): Comment
    {
        return static::resolve($type)['comment']::findOrFail($id);
    }
}
