<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_add_course_and_submit_enrollment(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create([
            'course_code' => 'CS06',
            'title' => 'Object-Oriented Programming',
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

        $service = new EnrollmentService();
        $service->addCourse($enrollment, $course);

        $this->assertEquals(3, $enrollment->fresh()->total_units);
        $this->assertDatabaseHas('enrollment_items', [
            'enrollment_id' => $enrollment->id,
            'course_id' => $course->id,
        ]);

        $enrollment->submit();
        $this->assertEquals(Enrollment::STATUS_PENDING, $enrollment->fresh()->status);
    }

    public function test_admin_can_approve_and_cancel_enrollment_with_audit_log(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $adminUser = User::factory()->create(['role' => 'admin']);
        $admin = Admin::create([
            'user_id' => $adminUser->id,
            'employee_id' => 'EMP-001',
            'position' => 'Registrar',
        ]);

        $course = Course::create([
            'course_code' => 'CS06',
            'title' => 'Object-Oriented Programming',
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

        $service = new EnrollmentService();
        $service->addCourse($enrollment, $course);
        $enrollment->submit();

        // Approve enrollment
        $service->approveEnrollment($enrollment->fresh(), $admin);

        $this->assertEquals(Enrollment::STATUS_APPROVED, $enrollment->fresh()->status);
        $this->assertEquals(1, $course->fresh()->enrolled_count);
        $this->assertDatabaseHas('audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'APPROVE_ENROLLMENT',
        ]);

        // Cancel approved enrollment
        $service->cancelEnrollment($enrollment->fresh(), $admin);

        $this->assertEquals(Enrollment::STATUS_CANCELLED, $enrollment->fresh()->status);
        $this->assertEquals(0, $course->fresh()->enrolled_count);
        $this->assertEquals(2, AuditLog::count());
    }

    public function test_duplicate_course_cannot_be_added_to_same_enrollment(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create([
            'course_code' => 'CS06',
            'title' => 'Object-Oriented Programming',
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

        $service = new EnrollmentService();
        $service->addCourse($enrollment, $course);

        $this->expectException(DomainException::class);
        $service->addCourse($enrollment, $course);
    }
}
