<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentItem;
use App\Models\User;
use App\Services\Rules\RegistrationRule;
use DomainException;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    /** @var RegistrationRule[] */
    protected array $rules = [];

    /**
     * @param  RegistrationRule[]  $rules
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
            if (! $rule->validate($enrollment->user, $course)) {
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
        if (! $admin->canApproveEnrollments()) {
            throw new DomainException('You are not authorized to approve enrollments.');
        }

        DB::transaction(function () use ($enrollment, $admin) {
            $enrollment->loadMissing(['items.course', 'user']);

            if (empty($enrollment->user->student_number)) {
                $year = date('Y');

                // Find the highest sequential number already issued this year
                $highest = User::whereNotNull('student_number')
                    ->where('student_number', 'like', "{$year}-%")
                    ->get('student_number')
                    ->map(fn ($u) => (int) substr($u->student_number, 5))
                    ->max() ?? 0;

                $nextNumber = $highest + 1;
                $studentNumber = $year.'-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

                $enrollment->user->student_number = $studentNumber;
                $enrollment->user->save();
            }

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
        if (! $admin->canApproveEnrollments()) {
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
