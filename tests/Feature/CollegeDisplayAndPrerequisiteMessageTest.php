<?php

namespace Tests\Feature;

use App\Http\Controllers\CourseController;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentItem;
use App\Models\User;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollegeDisplayAndPrerequisiteMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrollment_service_throws_exact_missing_prerequisites_message(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'is_active' => true,
            'is_transferee' => false,
        ]);

        $reqPsa = Course::create([
            'course_code' => 'REQ-PSA',
            'title' => 'PSA Birth Certificate',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        $reqMed = Course::create([
            'course_code' => 'REQ-MED',
            'title' => 'Medical Clearance',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        $reqTor = Course::create([
            'course_code' => 'REQ-TOR',
            'title' => 'Transcript of Records',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        $program = Course::create([
            'course_code' => 'BSCS',
            'title' => 'BS Computer Science',
            'college' => CourseController::COLLEGES[3],
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 0,
        ]);

        $program->prerequisites()->sync([$reqPsa->id, $reqMed->id, $reqTor->id]);

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'semester' => '1st Semester 2026-2027',
            'status' => Enrollment::STATUS_DRAFT,
            'total_units' => 0,
        ]);

        /** @var EnrollmentService $service */
        $service = app(EnrollmentService::class);

        try {
            $service->addCourse($enrollment, $program);
            $this->fail('Expected DomainException was not thrown.');
        } catch (DomainException $e) {
            $this->assertSame(
                'You have not completed the required prerequisites for BSCS. Missing: REQ-PSA (PSA Birth Certificate), REQ-MED (Medical Clearance).',
                $e->getMessage()
            );
        }
    }

    public function test_admin_reports_and_student_history_display_unique_colleges(): void
    {
        $adminUser = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
        Admin::create([
            'user_id' => $adminUser->id,
            'employee_id' => 'EMP-501',
            'position' => 'Registrar',
        ]);

        $student = User::factory()->create([
            'name' => 'Student With Colleges',
            'role' => 'student',
            'student_number' => '2026-0010',
            'is_active' => true,
        ]);

        $noCollegeStudent = User::factory()->create([
            'name' => 'Student Without College',
            'role' => 'student',
            'student_number' => '2026-0011',
            'is_active' => true,
        ]);

        $courseA = Course::create([
            'course_code' => 'BSCS',
            'title' => 'BS Computer Science',
            'college' => 'College of Engineering and Computer Technology',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 1,
        ]);

        $courseB = Course::create([
            'course_code' => 'BSIT',
            'title' => 'BS Information Technology',
            'college' => 'College of Engineering and Computer Technology',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 1,
        ]);

        $courseC = Course::create([
            'course_code' => 'BSN',
            'title' => 'BS Nursing',
            'college' => 'College of Nursing',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 1,
        ]);

        $courseNoCollege = Course::create([
            'course_code' => 'GEN01',
            'title' => 'General Elective',
            'college' => null,
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 1,
        ]);

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'semester' => '1st Semester 2026-2027',
            'status' => Enrollment::STATUS_APPROVED,
            'total_units' => 9,
        ]);

        EnrollmentItem::create(['enrollment_id' => $enrollment->id, 'course_id' => $courseA->id]);
        EnrollmentItem::create(['enrollment_id' => $enrollment->id, 'course_id' => $courseB->id]);
        EnrollmentItem::create(['enrollment_id' => $enrollment->id, 'course_id' => $courseC->id]);

        $emptyCollegeEnrollment = Enrollment::create([
            'user_id' => $noCollegeStudent->id,
            'semester' => '1st Semester 2026-2027',
            'status' => Enrollment::STATUS_PENDING,
            'total_units' => 3,
        ]);

        EnrollmentItem::create(['enrollment_id' => $emptyCollegeEnrollment->id, 'course_id' => $courseNoCollege->id]);

        $this->actingAs($adminUser)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('College')
            ->assertSee('College of Engineering and Computer Technology, College of Nursing');

        $this->actingAs($student)
            ->get(route('enrollments.index'))
            ->assertOk()
            ->assertSee('College')
            ->assertSee('College of Engineering and Computer Technology, College of Nursing');

        $this->actingAs($noCollegeStudent)
            ->get(route('enrollments.index'))
            ->assertOk()
            ->assertSee('—');
    }

    public function test_admin_users_index_displays_student_college_and_excludes_admin_staff(): void
    {
        $adminUser = User::factory()->create([
            'name' => 'Chief Registrar User',
            'role' => 'admin',
            'is_active' => true,
        ]);
        Admin::create([
            'user_id' => $adminUser->id,
            'employee_id' => 'EMP-900',
            'position' => 'University Registrar',
        ]);

        $enrolledStudent = User::factory()->create([
            'name' => 'Enrolled Student',
            'role' => 'student',
            'is_active' => true,
        ]);

        $unenrolledStudent = User::factory()->create([
            'name' => 'Cancelled Only Student',
            'role' => 'student',
            'is_active' => true,
        ]);

        $nursingCourse = Course::create([
            'course_code' => 'BSN',
            'title' => 'BS Nursing',
            'college' => 'College of Nursing',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 1,
        ]);

        $agriCourse = Course::create([
            'course_code' => 'BSA',
            'title' => 'BS Agriculture',
            'college' => 'College of Agriculture',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 0,
        ]);

        $approvedEnrollment = Enrollment::create([
            'user_id' => $enrolledStudent->id,
            'semester' => '1st Semester 2026-2027',
            'status' => Enrollment::STATUS_APPROVED,
            'total_units' => 3,
        ]);
        EnrollmentItem::create(['enrollment_id' => $approvedEnrollment->id, 'course_id' => $nursingCourse->id]);

        // Newer cancelled enrollment should be ignored for student's college display
        $cancelledForEnrolled = Enrollment::create([
            'user_id' => $enrolledStudent->id,
            'semester' => '2nd Semester 2026-2027',
            'status' => Enrollment::STATUS_CANCELLED,
            'total_units' => 3,
        ]);
        EnrollmentItem::create(['enrollment_id' => $cancelledForEnrolled->id, 'course_id' => $agriCourse->id]);

        // Student with only a cancelled enrollment should show Not Enrolled
        $cancelledOnly = Enrollment::create([
            'user_id' => $unenrolledStudent->id,
            'semester' => '1st Semester 2026-2027',
            'status' => Enrollment::STATUS_CANCELLED,
            'total_units' => 3,
        ]);
        EnrollmentItem::create(['enrollment_id' => $cancelledOnly->id, 'course_id' => $agriCourse->id]);

        $this->actingAs($adminUser)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('College / Staff Role')
            ->assertSee('University Registrar')
            ->assertSee('College of Nursing')
            ->assertSee('Not Enrolled')
            ->assertDontSee('College of Agriculture');
    }
}
