<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use RuntimeException;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_code',
        'title',
        'college',
        'units',
        'max_slots',
        'enrolled_count',
    ];

    protected $casts = [
        'units' => 'integer',
        'max_slots' => 'integer',
        'enrolled_count' => 'integer',
    ];

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            Course::class,
            'course_prerequisites',
            'course_id',
            'prerequisite_course_id'
        )->withTimestamps();
    }

    public function hasAvailableSlot(): bool
    {
        return $this->enrolled_count < $this->max_slots;
    }

    public function deductSlot(): void
    {
        if (! $this->hasAvailableSlot()) {
            throw new RuntimeException("No available slots left for course {$this->course_code}.");
        }

        $this->enrolled_count += 1;
        $this->save();
    }

    public function releaseSlot(): void
    {
        if ($this->enrolled_count <= 0) {
            return;
        }

        $this->enrolled_count -= 1;
        $this->save();
    }
}