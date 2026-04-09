<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create sample courses
        $courses = [
            [
                'name' => 'Introduction to Laravel',
                'price' => 99.99,
                'description' => 'Learn the basics of Laravel framework',
                'status' => 'published'
            ],
            [
                'name' => 'Advanced PHP Programming',
                'price' => 149.99,
                'description' => 'Deep dive into PHP advanced concepts',
                'status' => 'published'
            ],
            [
                'name' => 'Web Development Fundamentals',
                'price' => 79.99,
                'description' => 'Learn HTML, CSS, and JavaScript',
                'status' => 'draft'
            ]
        ];

        foreach ($courses as $courseData) {
            $courseData['slug'] = \Illuminate\Support\Str::slug($courseData['name']);
            Course::create($courseData);
        }

        // Create sample students
        $students = [
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com'],
            ['name' => 'Bob Johnson', 'email' => 'bob@example.com'],
            ['name' => 'Alice Brown', 'email' => 'alice@example.com']
        ];

        foreach ($students as $studentData) {
            Student::create($studentData);
        }

        // Get created courses and students
        $courses = Course::all();
        $students = Student::all();

        // Create enrollments
        foreach ($courses as $course) {
            $enrolledStudents = $students->random(rand(1, 3));
            foreach ($enrolledStudents as $student) {
                Enrollment::create([
                    'course_id' => $course->id,
                    'student_id' => $student->id
                ]);
            }
        }

        // Create lessons for each course
        foreach ($courses as $course) {
            $lessons = [
                [
                    'title' => 'Getting Started',
                    'content' => 'Introduction to the course',
                    'order' => 1
                ],
                [
                    'title' => 'Core Concepts',
                    'content' => 'Understanding the main concepts',
                    'order' => 2
                ],
                [
                    'title' => 'Practical Examples',
                    'content' => 'Hands-on examples and exercises',
                    'order' => 3
                ]
            ];

            foreach ($lessons as $lessonData) {
                $course->lessons()->create($lessonData);
            }
        }
    }
}
