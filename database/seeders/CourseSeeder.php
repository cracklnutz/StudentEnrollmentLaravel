<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $coursesData = [
            [
                'course_code' => 'CS 101',
                'title' => 'Introduction to Computing',
                'units' => 3,
                'max_slots' => 40,
                'enrolled_count' => 15,
            ],
            [
                'course_code' => 'CS 102',
                'title' => 'Computer Programming 1',
                'units' => 3,
                'max_slots' => 35,
                'enrolled_count' => 20,
            ],
            [
                'course_code' => 'CS 103',
                'title' => 'Computer Programming 2',
                'units' => 3,
                'max_slots' => 35,
                'enrolled_count' => 10,
            ],
            [
                'course_code' => 'CS 201',
                'title' => 'Data Structures and Algorithms',
                'units' => 3,
                'max_slots' => 30,
                'enrolled_count' => 30,
            ],
            [
                'course_code' => 'MATH 101',
                'title' => 'Discrete Mathematics',
                'units' => 3,
                'max_slots' => 40,
                'enrolled_count' => 12,
            ],
            [
                'course_code' => 'CS 202',
                'title' => 'Object-Oriented Programming',
                'units' => 3,
                'max_slots' => 30,
                'enrolled_count' => 5,
            ],
            [
                'course_code' => 'CS 301',
                'title' => 'Design and Analysis of Algorithms',
                'units' => 3,
                'max_slots' => 25,
                'enrolled_count' => 0,
            ],
        ];

        $courses = [];

        foreach ($coursesData as $data) {
            $courses[$data['course_code']] = Course::updateOrCreate(
                ['course_code' => $data['course_code']],
                $data
            );
        }

        $prerequisitesMap = [
            'CS 103' => ['CS 102'],
            'CS 201' => ['CS 103', 'MATH 101'],
            'CS 202' => ['CS 103'],
            'CS 301' => ['CS 201', 'MATH 101'],
        ];

        foreach ($prerequisitesMap as $courseCode => $prereqCodes) {
            $prereqIds = collect($prereqCodes)
                ->map(fn (string $code) => $courses[$code]->id)
                ->all();

            $courses[$courseCode]->prerequisites()->sync($prereqIds);
        }
    }
}