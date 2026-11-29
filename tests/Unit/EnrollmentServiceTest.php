<?php

namespace Tests\Unit;

use App\Models\Course;
use App\Models\User;
use App\Services\EnrollmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class EnrollmentServiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(array $passedCourseIds = []): User
    {
        return new class($passedCourseIds) extends User {
            /** @var array<int> */
            private array $passedCourseIds;

            public function __construct(array $passedCourseIds = [])
            {
                parent::__construct();
                $this->passedCourseIds = $passedCourseIds;
            }

            public function hasPassedCourse(int $courseId): bool
            {
                return in_array($courseId, $this->passedCourseIds, true);
            }
        };
    }

    public function test_enroll_succeeds_and_deducts_slot_when_rules_pass(): void
    {
        $prereq = Course::create([
            'course_code' => 'CS 102',
            'title' => 'Computer Programming 1',
            'units' => 3,
            'max_slots' => 35,
            'enrolled_count' => 10,
        ]);

        $course = Course::create([
            'course_code' => 'CS 103',
            'title' => 'Computer Programming 2',
            'units' => 3,
            'max_slots' => 20,
            'enrolled_count' => 5,
        ]);

        $course->prerequisites()->sync([$prereq->id]);

        $student = $this->makeStudent([$prereq->id]);
        $service = new EnrollmentService();

        $updated = $service->enroll($student, $course);

        $this->assertSame(6, $updated->enrolled_count);
    }

    public function test_enroll_throws_validation_exception_without_deducting_slot_when_rules_fail(): void
    {
        $prereq = Course::create([
            'course_code' => 'CS 102',
            'title' => 'Computer Programming 1',
            'units' => 3,
            'max_slots' => 35,
            'enrolled_count' => 10,
        ]);

        $course = Course::create([
            'course_code' => 'CS 103',
            'title' => 'Computer Programming 2',
            'units' => 3,
            'max_slots' => 20,
            'enrolled_count' => 20,
        ]);

        $course->prerequisites()->sync([$prereq->id]);

        $student = $this->makeStudent();
        $service = new EnrollmentService();

        try {
            $service->enroll($student, $course);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            $messages = $e->errors()['course'] ?? [];
            $this->assertContains('Missing prerequisite(s) for CS 103.', $messages);
            $this->assertContains('No available slots left for CS 103.', $messages);
        }

        $this->assertSame(20, $course->fresh()->enrolled_count);
    }

    public function test_drop_releases_slot_safely(): void
    {
        $course = Course::create([
            'course_code' => 'CS 202',
            'title' => 'Object-Oriented Programming',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 4,
        ]);

        $service = new EnrollmentService();
        $updated = $service->drop($course);

        $this->assertSame(3, $updated->enrolled_count);
    }
}