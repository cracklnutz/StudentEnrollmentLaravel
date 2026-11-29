<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'student_courses', 'user_id', 'course_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function passedCourses(): BelongsToMany
    {
        return $this->courses()->wherePivot('status', 'passed');
    }

    public function hasPassedCourse(int $courseId): bool
    {
        if ($this->relationLoaded('passedCourses')) {
            return $this->passedCourses->contains('id', $courseId);
        }

        return $this->passedCourses()->where('courses.id', $courseId)->exists();
    }
}