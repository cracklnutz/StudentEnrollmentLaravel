<?php

namespace App\Rules;

use App\Models\Course;
use App\Models\User;

class PrerequisiteRule extends RegistrationRule
{
    public function validate(User $student, Course $course): bool
    {
        $prerequisites = $course->prerequisites()->get();

        foreach ($prerequisites as $prerequisite) {
            if (! method_exists($student, 'hasPassedCourse') || ! $student->hasPassedCourse($prerequisite->id)) {
                return false;
            }
        }

        return true;
    }

    public function failureMessage(Course $course): string
    {
        return "Missing prerequisite(s) for {$course->course_code}.";
    }

    public function getErrorMessage(): string
    {
        return method_exists($this, 'message')
            ? $this->message()
            : 'You have not completed the required prerequisites for this program.';
    }
}
