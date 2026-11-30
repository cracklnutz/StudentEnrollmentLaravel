<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'student_number', 'role', 'is_active', 'is_transferee'])]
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
            'is_active' => 'boolean',
            'is_transferee' => 'boolean',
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
        if ($this->passedCourses()->where('courses.id', $courseId)->exists()) {
            return true;
        }

        return EnrollmentItem::whereHas('enrollment', function ($query) {
            $query->where('user_id', $this->id);
        })
            ->where('course_id', $courseId)
            ->where('grade_status', 'passed')
            ->exists();
    }

    public function activate(): void
    {
        $this->is_active = true;
        $this->save();
    }

    public function deactivate(): void
    {
        $this->is_active = false;
        $this->save();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class);
    }
}
