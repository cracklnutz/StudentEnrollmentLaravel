<?php

namespace App\Rules;

use App\Models\Course;
use App\Models\User;

class SlotRule extends RegistrationRule
{
    public function validate(User $student, Course $course): bool
    {
        return $course->hasAvailableSlot();
    }

    public function failureMessage(Course $course): string
    {
        return "No available slots left for {$course->course_code}.";
    }

    public function getErrorMessage(): string
    {
        return method_exists($this, 'message')
            ? $this->message()
            : 'This program has reached its maximum slot capacity.';
    }
}
