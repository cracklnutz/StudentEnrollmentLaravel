<?php

namespace App\Rules;

use App\Models\Course;
use App\Models\User;

class PrerequisiteRule extends RegistrationRule
{
    /** @var array<int, string> */
    private array $missingPrerequisites = [];

    private ?Course $failedCourse = null;

    public function validate(User $student, Course $course): bool
    {
        $this->missingPrerequisites = [];
        $this->failedCourse = null;

        $prerequisites = $course->prerequisites()->get();

        foreach ($prerequisites as $prerequisite) {
            // REQ-TOR is only enforced for transferee students
            if (strtoupper(trim($prerequisite->course_code)) === 'REQ-TOR' && ! $student->is_transferee) {
                continue;
            }

            if (! method_exists($student, 'hasPassedCourse') || ! $student->hasPassedCourse($prerequisite->id)) {
                $label = "{$prerequisite->course_code} ({$prerequisite->title})";
                if (! in_array($label, $this->missingPrerequisites, true)) {
                    $this->missingPrerequisites[] = $label;
                }
            }
        }

        if (! empty($this->missingPrerequisites)) {
            $this->failedCourse = $course;
        }

        return empty($this->missingPrerequisites);
    }

    public function failureMessage(Course $course): string
    {
        $message = "You have not completed the required prerequisites for {$course->course_code}.";

        if (! empty($this->missingPrerequisites)) {
            $message .= ' Missing: '.implode(', ', $this->missingPrerequisites).'.';
        }

        return $message;
    }

    public function getErrorMessage(): string
    {
        if ($this->failedCourse !== null) {
            return $this->failureMessage($this->failedCourse);
        }

        return method_exists($this, 'message')
            ? $this->message()
            : 'You have not completed the required prerequisites for this program.';
    }
}
