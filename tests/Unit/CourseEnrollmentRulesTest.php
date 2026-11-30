<?php

namespace Tests\Unit;

use App\Models\Course;
use App\Models\User;
use App\Rules\PrerequisiteRule;
use App\Rules\SlotRule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class CourseEnrollmentRulesTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(array $passedCourseIds = []): User
    {
        return new class($passedCourseIds) extends User
        {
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

    public function test_prerequisite_rule_passes_when_student_has_passed_all_prerequisites(): void
    {
        $prereq1 = Course::create([
            'course_code' => 'CS 102',
            'title' => 'Computer Programming 1',
            'units' => 3,
            'max_slots' => 35,
            'enrolled_count' => 10,
        ]);

        $prereq2 = Course::create([
            'course_code' => 'MATH 101',
            'title' => 'Discrete Mathematics',
            'units' => 3,
            'max_slots' => 40,
            'enrolled_count' => 10,
        ]);

        $course = Course::create([
            'course_code' => 'CS 201',
            'title' => 'Data Structures and Algorithms',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 5,
        ]);

        $course->prerequisites()->sync([$prereq1->id, $prereq2->id]);

        $student = $this->makeStudent([$prereq1->id, $prereq2->id]);
        $rule = new PrerequisiteRule;

        $this->assertTrue($rule->validate($student, $course));
    }

    public function test_prerequisite_rule_fails_when_a_prerequisite_is_missing(): void
    {
        $prereq1 = Course::create([
            'course_code' => 'CS 102',
            'title' => 'Computer Programming 1',
            'units' => 3,
            'max_slots' => 35,
            'enrolled_count' => 10,
        ]);

        $prereq2 = Course::create([
            'course_code' => 'MATH 101',
            'title' => 'Discrete Mathematics',
            'units' => 3,
            'max_slots' => 40,
            'enrolled_count' => 10,
        ]);

        $course = Course::create([
            'course_code' => 'CS 201',
            'title' => 'Data Structures and Algorithms',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 5,
        ]);

        $course->prerequisites()->sync([$prereq1->id, $prereq2->id]);

        $student = $this->makeStudent([$prereq1->id]);
        $rule = new PrerequisiteRule;

        $this->assertFalse($rule->validate($student, $course));
        $this->assertSame(
            'You have not completed the required prerequisites for CS 201. Missing: MATH 101 (Discrete Mathematics).',
            $rule->failureMessage($course)
        );
        $this->assertSame(
            'You have not completed the required prerequisites for CS 201. Missing: MATH 101 (Discrete Mathematics).',
            $rule->getErrorMessage()
        );
    }

    public function test_prerequisite_rule_lists_all_missing_prerequisites_and_respects_transferee_skip(): void
    {
        $prereq1 = Course::create([
            'course_code' => 'CS 102',
            'title' => 'Computer Programming 1',
            'units' => 3,
            'max_slots' => 35,
            'enrolled_count' => 10,
        ]);

        $prereq2 = Course::create([
            'course_code' => 'MATH 101',
            'title' => 'Discrete Mathematics',
            'units' => 3,
            'max_slots' => 40,
            'enrolled_count' => 10,
        ]);

        $reqTor = Course::create([
            'course_code' => 'REQ-TOR',
            'title' => 'Transcript of Records',
            'units' => 0,
            'max_slots' => 500,
            'enrolled_count' => 0,
        ]);

        $course = Course::create([
            'course_code' => 'CS 201',
            'title' => 'Data Structures and Algorithms',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 5,
        ]);

        $course->prerequisites()->sync([$prereq1->id, $prereq2->id, $reqTor->id]);

        $nonTransferee = $this->makeStudent([]);
        $nonTransferee->is_transferee = false;
        $rule = new PrerequisiteRule;

        $this->assertFalse($rule->validate($nonTransferee, $course));
        $this->assertSame(
            'You have not completed the required prerequisites for CS 201. Missing: CS 102 (Computer Programming 1), MATH 101 (Discrete Mathematics).',
            $rule->failureMessage($course)
        );

        $transferee = $this->makeStudent([$prereq1->id, $prereq2->id]);
        $transferee->is_transferee = true;
        $this->assertFalse($rule->validate($transferee, $course));
        $this->assertSame(
            'You have not completed the required prerequisites for CS 201. Missing: REQ-TOR (Transcript of Records).',
            $rule->getErrorMessage()
        );

        $passingStudent = $this->makeStudent([$prereq1->id, $prereq2->id, $reqTor->id]);
        $passingStudent->is_transferee = true;
        $this->assertTrue($rule->validate($passingStudent, $course));
        $this->assertSame(
            'You have not completed the required prerequisites for CS 201.',
            $rule->failureMessage($course)
        );
    }

    public function test_slot_rule_and_course_slot_methods_work_as_expected(): void
    {
        $course = Course::create([
            'course_code' => 'CS 301',
            'title' => 'Design and Analysis of Algorithms',
            'units' => 3,
            'max_slots' => 1,
            'enrolled_count' => 0,
        ]);

        $student = $this->makeStudent();
        $slotRule = new SlotRule;

        $this->assertTrue($course->hasAvailableSlot());
        $this->assertTrue($slotRule->validate($student, $course));

        $course->deductSlot();
        $course->refresh();

        $this->assertSame(1, $course->enrolled_count);
        $this->assertFalse($course->hasAvailableSlot());
        $this->assertFalse($slotRule->validate($student, $course));
        $this->assertSame('No available slots left for CS 301.', $slotRule->failureMessage($course));

        $this->expectException(RuntimeException::class);
        $course->deductSlot();
    }

    public function test_release_slot_decrements_enrolled_count_and_never_goes_below_zero(): void
    {
        $course = Course::create([
            'course_code' => 'CS 202',
            'title' => 'Object-Oriented Programming',
            'units' => 3,
            'max_slots' => 30,
            'enrolled_count' => 1,
        ]);

        $course->releaseSlot();
        $this->assertSame(0, $course->fresh()->enrolled_count);

        $course->releaseSlot();
        $this->assertSame(0, $course->fresh()->enrolled_count);
    }
}
