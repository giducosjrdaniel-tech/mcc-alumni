<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\BatchYr;
use App\Models\Category;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedReferenceData();
    }

    protected function seedAdmin(): void
    {
        Admin::firstOrCreate(
            ['user' => env('ADMIN_DEFAULT_USER', 'admin')],
            [
                'password' => env('ADMIN_DEFAULT_PASSWORD', 'admin123'),
                'firstname' => 'System',
                'lastname' => 'Administrator',
                'created_on' => now(),
                'notification_timestamp' => now(),
            ]
        );
    }

    /**
     * Departments, courses, batch years and work classifications the admin
     * console needs before any alumni can be added.
     */
    protected function seedReferenceData(): void
    {
        $departments = [
            'College of Computer Studies',
            'College of Business and Accountancy',
            'College of Education',
            'College of Engineering',
            'College of Criminal Justice Education',
            'College of Nursing',
        ];

        foreach ($departments as $name) {
            Department::firstOrCreate(['department_name' => $name]);
        }

        $courses = [
            ['BSIT', 'Bachelor of Science in Information Technology', 'College of Computer Studies'],
            ['BSCS', 'Bachelor of Science in Computer Science', 'College of Computer Studies'],
            ['BSBA', 'Bachelor of Science in Business Administration', 'College of Business and Accountancy'],
            ['BSA', 'Bachelor of Science in Accountancy', 'College of Business and Accountancy'],
            ['BEED', 'Bachelor of Elementary Education', 'College of Education'],
            ['BSED', 'Bachelor of Secondary Education', 'College of Education'],
            ['BSCE', 'Bachelor of Science in Civil Engineering', 'College of Engineering'],
            ['BSCRIM', 'Bachelor of Science in Criminology', 'College of Criminal Justice Education'],
            ['BSN', 'Bachelor of Science in Nursing', 'College of Nursing'],
        ];

        foreach ($courses as [$code, $name, $department]) {
            Course::firstOrCreate(
                ['courCode' => $code],
                ['course_name' => $name, 'department' => $department]
            );
        }

        foreach (range(now()->year, now()->year - 24) as $year) {
            BatchYr::firstOrCreate(['batch_yrs' => (string) $year]);
        }

        $categories = [
            'Government', 'Private Sector', 'Self-employed', 'Overseas (OFW)',
            'Education', 'Healthcare', 'Information Technology', 'Engineering',
            'Business & Finance', 'Not Employed',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['category_name' => $name]);
        }
    }
}
