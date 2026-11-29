<?php

namespace App\Services;

<<<<<<< HEAD
use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentItem;
use App\Services\Rules\RegistrationRule;
use DomainException;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    /** @var RegistrationRule[] */
    protected array $rules = [];

    /**
     * @param RegistrationRule[] $rules
     */
    public function __construct(array $rules = [])
    {
        $this->rules = $rules;
    }

    public function addCourse(Enrollment $enrollment, Course $course): void
    {
        if ($enrollment->status !== Enrollment::STATUS_DRAFT) {
            throw new DomainException('Courses can only be added while the enrollment is in draft status.');
        }

        $alreadyAdded = $enrollment->items()
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyAdded) {
            throw new DomainException("{$course->course_code} is already in your enrollment list.");
        }

        // Polymorphic rule validation (PrerequisiteRule, SlotRule, etc.)
        foreach ($this->rules as $rule) {
            if (!$rule->validate($enrollment->user, $course)) {
                throw new DomainException($rule->getErrorMessage());
            }
        }

        DB::transaction(function () use ($enrollment, $course) {
            EnrollmentItem::create([
                'enrollment_id' => $enrollment->id,
                'course_id' => $course->id,
                'grade_status' => 'enrolled',
            ]);

            $enrollment->total_units = (int) $enrollment->total_units + (int) $course->units;
            $enrollment->save();
        });
    }

    public function approveEnrollment(Enrollment $enrollment, Admin $admin): void
    {
        if (!$admin->canApproveEnrollments()) {
            throw new DomainException('You are not authorized to approve enrollments.');
        }

        DB::transaction(function () use ($enrollment, $admin) {
            $enrollment->loadMissing(['items.course', 'user']);

            $enrollment->approve($admin->id);

            foreach ($enrollment->items as $item) {
                $item->course->deductSlot();
            }

            AuditLog::record(
                $admin->id,
                'APPROVE_ENROLLMENT',
                "Approved enrollment #{$enrollment->id} for {$enrollment->user->name} ({$enrollment->semester})."
            );
        });
    }

    public function cancelEnrollment(Enrollment $enrollment, Admin $admin): void
    {
        if (!$admin->canApproveEnrollments()) {
            throw new DomainException('You are not authorized to cancel enrollments.');
        }

        DB::transaction(function () use ($enrollment, $admin) {
            $enrollment->loadMissing(['items.course', 'user']);
            $wasApproved = $enrollment->status === Enrollment::STATUS_APPROVED;

            $enrollment->cancel();

            if ($wasApproved) {
                foreach ($enrollment->items as $item) {
                    $item->course->releaseSlot();
                }
            }

            AuditLog::record(
                $admin->id,
                'CANCEL_ENROLLMENT',
                "Cancelled enrollment #{$enrollment->id} for {$enrollment->user->name}."
            );
        });
    }
}
=======
use App\Models\Course;
use App\Models\User;
use App\Rules\PrerequisiteRule;
use App\Rules\RegistrationRule;
use App\Rules\SlotRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentService
{
    /** @var array<int, RegistrationRule> */
    private array $rules;

    /**
     * @param  array<int, RegistrationRule>|null  $rules
     */
    public function __construct(?array $rules = null)
    {
        $this->rules = $rules ?? [
            new PrerequisiteRule(),
            new SlotRule(),
        ];
    }

    /**
     * Validate all registration rules and deduct a course slot inside a transaction.
     *
     * @throws ValidationException
     */
    public function enroll(User $student, Course $course): Course
    {
        $errors = [];

        foreach ($this->rules as $rule) {
            if (! $rule->validate($student, $course)) {
                $errors[] = $rule->failureMessage($course);
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages([
                'course' => $errors,
            ]);
        }

        return DB::transaction(function () use ($course): Course {
            $course->refresh();
            $course->deductSlot();

            return $course->fresh() ?? $course;
        });
    }

    /**
     * Release an enrolled slot when a student drops or cancels a course.
     */
    public function drop(Course $course): Course
    {
        return DB::transaction(function () use ($course): Course {
            $course->refresh();
            $course->releaseSlot();

            return $course->fresh() ?? $course;
        });
    }
}
>>>>>>> origin/provida-studentenrollment
