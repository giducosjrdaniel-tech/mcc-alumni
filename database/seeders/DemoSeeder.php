<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\BatchYr;
use App\Models\Course;
use App\Models\Event;
use App\Models\Forum;
use App\Models\Gallery;
use App\Models\Job;
use App\Models\News;
use App\Models\SurveySet;
use Illuminate\Database\Seeder;

/**
 * Sample content for trying the app out.
 *
 *   php artisan db:seed --class=DemoSeeder
 *
 * Not run by the default seeder — production installs start empty.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::first();
        $batch = BatchYr::first();

        $alumni = Alumni::firstOrCreate(
            ['email' => 'test.alumni@example.com'],
            [
                'firstname' => 'Juan',
                'lastname' => 'Dela Cruz',
                'studentid' => '2019-00123',
                'password' => 'password123',
                'course' => $course?->id,
                'batch' => $batch?->id,
                'gender' => 'Male',
                'city' => 'Daet',
                'state' => 'Camarines Norte',
                'verified' => true,
                'email_verified' => true,
                'forms_completed' => true,
                'work_status' => 'Employed',
                'work_classification' => 'Information Technology',
                'company' => 'Acme Corporation',
                'position' => 'Software Developer',
                'bio' => 'BSIT graduate working in web development.',
            ]
        );

        // A second, unclaimed record so the "claim your account" flow can be tried:
        // register with last name "Santos" and student ID 2020-00456.
        Alumni::firstOrCreate(
            ['email' => 'unclaimed@example.com'],
            [
                'firstname' => 'Maria',
                'lastname' => 'Santos',
                'studentid' => '2020-00456',
                'course' => $course?->id,
                'batch' => $batch?->id,
                'verified' => false,
            ]
        );

        News::firstOrCreate(
            ['news_title' => 'Alumni Homecoming 2026'],
            [
                'news_author' => 'Alumni Office',
                'news_description' => '<p>Save the date — the annual homecoming returns this December. '
                    .'Registration opens next month.</p>',
                'news_created' => now()->format('F j, Y H:i:s'),
            ]
        );

        Event::firstOrCreate(
            ['event_title' => 'General Alumni Assembly'],
            [
                'event_date' => now()->addMonth()->toDateString(),
                'event_venue' => 'Madridejos Community College Gymnasium',
                'event_author' => 'Alumni Office',
                'event_description' => '<p>Annual assembly and election of association officers.</p>',
                'event_created' => now()->format('F j, Y H:i:s'),
            ]
        );

        Job::firstOrCreate(
            ['job_title' => 'Junior Web Developer'],
            [
                'company_name' => 'Acme Corporation',
                'job_description' => '<p>Build and maintain internal web applications.</p>',
                'about_the_role' => 'Work alongside a small product team on Laravel applications.',
                'expertise_specification' => "PHP, Laravel, MySQL\nGit and basic CI",
                'status' => 'Active',
                'work_time' => 'Full-time',
                'location' => 'Naga City',
                'salary_range' => 'PHP 25,000 – 35,000',
                'job_categories' => 'Information Technology',
                'job_created' => now()->format('F j, Y H:i:s'),
            ]
        );

        Gallery::firstOrCreate(
            ['gallery_name' => 'Homecoming 2025 Photos'],
            ['created_on' => now()->format('F j, Y H:i:s')]
        );

        $survey = SurveySet::firstOrCreate(
            ['survey_title' => 'Graduate Tracer Study 2026'],
            [
                'survey_desc' => 'Help the college understand where its graduates are working.',
                'surveys_created' => now()->format('F j, Y H:i:s'),
            ]
        );

        $questions = [
            ['Are you currently employed?', 'radio', ['Yes', 'No']],
            ['Which sector do you work in?', 'select', ['Government', 'Private', 'Self-employed', 'Overseas']],
            ['Which skills from your course do you use?', 'checkbox', ['Technical', 'Communication', 'Leadership', 'Research']],
            ['How could the college better prepare graduates?', 'textarea', null],
        ];

        foreach ($questions as [$text, $type, $options]) {
            $survey->questions()->firstOrCreate(
                ['question' => $text],
                ['type' => $type, 'frm_option' => $options, 'date_create' => now()->format('F j, Y H:i:s')]
            );
        }

        Forum::firstOrCreate(
            ['forumName' => 'Introduce yourself'],
            [
                'forumDescription' => 'New to the portal? Say hello and tell us what batch you are from.',
                'alumniId' => $alumni->id,
                'createdAt' => now()->format('F j, Y H:i:s'),
            ]
        );
    }
}
