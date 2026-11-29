<?php

namespace App\Services;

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