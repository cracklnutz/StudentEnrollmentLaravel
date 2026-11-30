<?php

namespace Tests\Feature;

use App\Http\Controllers\CourseController;
use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_metrics_and_recent_audit_logs(): void
    {
        $adminUser = User::factory()->create([
            'name' => 'Registrar Admin',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $admin = Admin::create([
            'user_id' => $adminUser->id,
            'employee_id' => 'EMP-100',
            'position' => 'Chief Registrar',
        ]);

        $activeStudent = User::factory()->create([
            'role' => 'student',
            'is_active' => true,
        ]);

        User::factory()->create([
            'role' => 'student',
            'is_active' => false,
        ]);

        Course::create([
            'course_code' => 'BSCS',
            'title' => 'BS Computer Science',
            'college' => CourseController::COLLEGES[0],
            'units' => 0,
            'max_slots' => 40,
            'enrolled_count' => 15,
        ]);

        Course::create([
            'course_code' => 'REQ-PSA',
            'title' => 'PSA Birth Certificate',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        Enrollment::create([
            'user_id' => $activeStudent->id,
            'semester' => '1st Semester 2026-2027',
            'status' => Enrollment::STATUS_PENDING,
            'total_units' => 0,
        ]);

        Enrollment::create([
            'user_id' => $activeStudent->id,
            'semester' => '2nd Semester 2026-2027',
            'status' => Enrollment::STATUS_APPROVED,
            'total_units' => 0,
        ]);

        AuditLog::record($admin->id, 'APPROVE_ENROLLMENT', 'Approved enrollment #2 for student.');

        $response = $this->actingAs($adminUser)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Registrar Admin')
            ->assertSee('EMP-100')
            ->assertSee('Chief Registrar')
            ->assertSee('Pending Approvals')
            ->assertSee('Remaining Program Slots')
            ->assertSee('25')
            ->assertSee('APPROVE_ENROLLMENT')
            ->assertSee('Approved enrollment #2 for student.');
    }

    public function test_student_dashboard_excludes_req_tor_for_freshman_and_shows_enrollment_actions(): void
    {
        $student = User::factory()->create([
            'name' => 'Freshman Student',
            'role' => 'student',
            'student_number' => null,
            'is_transferee' => false,
            'is_active' => true,
        ]);

        $reqPsa = Course::create([
            'course_code' => 'REQ-PSA',
            'title' => 'PSA Birth Certificate',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        Course::create([
            'course_code' => 'REQ-TOR',
            'title' => 'Transcript of Records',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        $response = $this->actingAs($student)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Freshman Student')
            ->assertSee('Pending Enrollment Approval')
            ->assertSee('New Student / Freshman')
            ->assertSee('0 / 1 Verified')
            ->assertSee('REQ-PSA')
            ->assertDontSee('REQ-TOR')
            ->assertSee('Enroll Now');

        DB::table('student_courses')->insert([
            'user_id' => $student->id,
            'course_id' => $reqPsa->id,
            'status' => 'passed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $program = Course::create([
            'course_code' => 'BSCS',
            'title' => 'BS Computer Science',
            'college' => CourseController::COLLEGES[0],
            'units' => 0,
            'max_slots' => 40,
            'enrolled_count' => 1,
        ]);

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'semester' => '1st Semester 2026-2027',
            'status' => Enrollment::STATUS_APPROVED,
            'total_units' => 0,
        ]);

        EnrollmentItem::create([
            'enrollment_id' => $enrollment->id,
            'course_id' => $program->id,
        ]);

        $student->update(['student_number' => '2026-0001']);

        $this->actingAs($student->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('2026-0001')
            ->assertSee('1 / 1 Verified')
            ->assertSee('All Requirements Verified')
            ->assertSee('BSCS')
            ->assertSee('View / Print COR');
    }

    public function test_transferee_student_dashboard_includes_req_tor(): void
    {
        $transferee = User::factory()->create([
            'name' => 'Transfer Student',
            'role' => 'student',
            'is_transferee' => true,
            'is_active' => true,
        ]);

        Course::create([
            'course_code' => 'REQ-PSA',
            'title' => 'PSA Birth Certificate',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        Course::create([
            'course_code' => 'REQ-TOR',
            'title' => 'Transcript of Records',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        $this->actingAs($transferee)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Transferee')
            ->assertSee('0 / 2 Verified')
            ->assertSee('REQ-PSA')
            ->assertSee('REQ-TOR');
    }
}
