<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $leadAdmin = User::unguarded(fn () => User::updateOrCreate(
            ['email' => 'jhijhi2112@gmail.com'],
            [
                'name' => 'Jireh Peronce Martinez',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'is_transferee' => false,
                'student_number' => null,
                'email_verified_at' => now(),
            ]
        ));

        Admin::updateOrCreate(
            ['user_id' => $leadAdmin->id],
            [
                'employee_id' => 'EMP-001',
                'position' => 'University Registrar',
            ]
        );

        $registrarAdmin = User::unguarded(fn () => User::updateOrCreate(
            ['email' => 'admin@usm.edu.ph'],
            [
                'name' => 'University Registrar',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'is_transferee' => false,
                'student_number' => null,
                'email_verified_at' => now(),
            ]
        ));

        Admin::updateOrCreate(
            ['user_id' => $registrarAdmin->id],
            [
                'employee_id' => 'EMP-002',
                'position' => 'Admissions Officer',
            ]
        );

        User::unguarded(fn () => User::updateOrCreate(
            ['email' => 'student@usm.edu.ph'],
            [
                'name' => 'Juan Dela Cruz',
                'password' => Hash::make('password'),
                'role' => 'student',
                'is_active' => true,
                'is_transferee' => false,
                'student_number' => null,
                'email_verified_at' => now(),
            ]
        ));

        User::unguarded(fn () => User::updateOrCreate(
            ['email' => 'transferee@usm.edu.ph'],
            [
                'name' => 'Maria Santos',
                'password' => Hash::make('password'),
                'role' => 'student',
                'is_active' => true,
                'is_transferee' => true,
                'student_number' => null,
                'email_verified_at' => now(),
            ]
        ));

        $requirements = [
            'REQ-SHS'  => 'Senior High School Report Card (Form 138)',
            'REQ-PSA'  => 'PSA Birth Certificate',
            'REQ-GM'   => 'Certificate of Good Moral Character',
            'REQ-EXAM' => 'University Entrance Examination Result',
            'REQ-ID'   => '2x2 ID Picture (White Background)',
            'REQ-MED'  => 'Medical & Dental Clearance',
            'REQ-TOR'  => 'Official Transcript of Records (Transferees Only)',
        ];

        $reqIds = [];
        foreach ($requirements as $code => $title) {
            $req = Course::updateOrCreate(
                ['course_code' => $code],
                [
                    'title' => $title,
                    'college' => 'Admissions Requirements',
                    'units' => 0,
                    'max_slots' => 500,
                    'enrolled_count' => 0,
                ]
            );
            $reqIds[] = $req->id;
        }

        $programs = [
            ['course_code' => 'BSCS',      'title' => 'Bachelor of Science in Computer Science',     'max_slots' => 30],
            ['course_code' => 'BSIT',      'title' => 'Bachelor of Science in Information Technology', 'max_slots' => 40],
            ['course_code' => 'BSINFOSYS', 'title' => 'Bachelor of Science in Information Systems',    'max_slots' => 30],
            ['course_code' => 'BLIS',      'title' => 'Bachelor of Library and Information Science',   'max_slots' => 25],
        ];

        foreach ($programs as $prog) {
            $course = Course::updateOrCreate(
                ['course_code' => $prog['course_code']],
                [
                    'title' => $prog['title'],
                    'college' => 'College of Engineering and Information Technology',
                    'units' => 0,
                    'max_slots' => $prog['max_slots'],
                    'enrolled_count' => 0,
                ]
            );
            $course->prerequisites()->syncWithoutDetaching($reqIds);
        }
    }
}
