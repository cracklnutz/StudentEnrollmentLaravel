<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Rules\PrerequisiteRule;
use App\Services\EnrollmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentNumberAndTransfereeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Student number is auto-generated (YYYY-XXXX) on first enrollment approval.
     */
    public function test_student_number_is_auto_generated_on_enrollment_approval(): void
    {
        $student = User::factory()->create(['role' => 'student', 'student_number' => null]);
        $adminUser = User::factory()->create(['role' => 'admin']);
        $admin = Admin::create([
            'user_id' => $adminUser->id,
            'employee_id' => 'EMP-001',
            'position' => 'Registrar',
        ]);

        $course = Course::create([
            'course_code' => 'CS01',
            'title' => 'Introduction to Computing',
            'units' => 3,
            'max_slots' => 40,
            'enrolled_count' => 0,
        ]);

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'semester' => '1st Semester 2026-2027',
            'status' => Enrollment::STATUS_DRAFT,
            'total_units' => 0,
        ]);

        $service = new EnrollmentService;
        $service->addCourse($enrollment, $course);
        $enrollment->submit();

        $service->approveEnrollment($enrollment->fresh(), $admin);

        $student->refresh();
        $this->assertNotNull($student->student_number);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{4}$/', $student->student_number);
    }

    /**
     * A second approval must not change an already-assigned student number.
     */
    public function test_existing_student_number_is_not_overwritten_on_approval(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'student_number' => '2026-0001',
        ]);

        $adminUser = User::factory()->create(['role' => 'admin']);
        $admin = Admin::create([
            'user_id' => $adminUser->id,
            'employee_id' => 'EMP-002',
            'position' => 'Registrar',
        ]);

        $course = Course::create([
            'course_code' => 'CS02',
            'title' => 'Data Structures',
            'units' => 3,
            'max_slots' => 40,
            'enrolled_count' => 0,
        ]);

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'semester' => '2nd Semester 2026-2027',
            'status' => Enrollment::STATUS_DRAFT,
            'total_units' => 0,
        ]);

        $service = new EnrollmentService;
        $service->addCourse($enrollment, $course);
        $enrollment->submit();
        $service->approveEnrollment($enrollment->fresh(), $admin);

        $this->assertSame('2026-0001', $student->fresh()->student_number);
    }

    /**
     * Non-transferee students are NOT blocked by REQ-TOR prerequisites.
     */
    public function test_req_tor_is_skipped_for_non_transferee_students(): void
    {
        $reqTor = Course::create([
            'course_code' => 'REQ-TOR',
            'title' => 'Transcript of Records',
            'units' => 0,
            'max_slots' => 999,
            'enrolled_count' => 0,
        ]);

        $program = Course::create([
            'course_code' => 'CS03',
            'title' => 'Operating Systems',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 0,
        ]);

        $program->prerequisites()->sync([$reqTor->id]);

        $newStudent = User::factory()->create([
            'role' => 'student',
            'is_transferee' => false,
        ]);

        $rule = new PrerequisiteRule;

        // Non-transferee should pass even though they have not passed REQ-TOR
        $this->assertTrue($rule->validate($newStudent, $program));
    }

    /**
     * Transferee students ARE blocked by REQ-TOR when they haven't passed it.
     */
    public function test_req_tor_is_enforced_for_transferee_students(): void
    {
        $reqTor = Course::create([
            'course_code' => 'REQ-TOR',
            'title' => 'Transcript of Records',
            'units' => 0,
            'max_slots' => 999,
            'enrolled_count' => 0,
        ]);

        $program = Course::create([
            'course_code' => 'CS04',
            'title' => 'Software Engineering',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 0,
        ]);

        $program->prerequisites()->sync([$reqTor->id]);

        $transferee = User::factory()->create([
            'role' => 'student',
            'is_transferee' => true,
        ]);

        $rule = new PrerequisiteRule;

        // Transferee who hasn't passed REQ-TOR should fail
        $this->assertFalse($rule->validate($transferee, $program));
    }
}
