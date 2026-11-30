<?php

namespace App\Rules;

use App\Models\Course;
use App\Models\User;

abstract class RegistrationRule
{
    abstract public function validate(User $student, Course $course): bool;

    abstract public function failureMessage(Course $course): string;

    public function getErrorMessage(): string
    {
        return method_exists($this, 'message')
            ? $this->message()
            : 'You are not eligible to register for this program.';
    }
}
