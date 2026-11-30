<?php

namespace Tests\Unit;

use App\Contracts\ReportInterface;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentItem;
use App\Models\User;
use App\Reports\EnrollmentSummaryReport;
use App\Reports\StudentCORReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_implement_report_interface_and_generate_expected_data(): void
    {
        $student = User::factory()->create([
            'student_number' => '2026-0001',
            'role' => 'student',
            'is_active' => true,
        ]);

        $course = Course::create([
            'course_code' => 'CS 101',
            'title' => 'Introduction to Computing',
            'college' => 'CEIT',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 1,
        ]);

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'semester' => '1st Semester 2026-2027',
            'status' => 'approved',
            'total_units' => 3,
        ]);

        EnrollmentItem::create([
            'enrollment_id' => $enrollment->id,
            'course_id' => $course->id,
        ]);

        $summaryReport = new EnrollmentSummaryReport();
        $this->assertInstanceOf(ReportInterface::class, $summaryReport);

        $summaryData = $summaryReport->generate(['semester' => '1st Semester 2026-2027']);
        $this->assertSame(1, $summaryData['counts']['approved']);
        $this->assertSame(3, $summaryData['total_approved_units']);

        $corReport = new StudentCORReport();
        $this->assertInstanceOf(ReportInterface::class, $corReport);

        $corData = $corReport->generate(['enrollment_id' => $enrollment->id]);
        $this->assertSame($student->id, $corData['student']->id);
        $this->assertSame(3, $corData['total_units']);
    }
}
