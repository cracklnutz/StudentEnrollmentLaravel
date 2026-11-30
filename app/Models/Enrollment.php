<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id',
        'approved_by_admin_id',
        'semester',
        'status',
        'total_units',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by_admin_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(EnrollmentItem::class);
    }

    public function submit(): void
    {
        if ($this->status !== self::STATUS_DRAFT) {
            throw new DomainException('Only draft enrollments can be submitted.');
        }

        if ($this->items()->count() === 0) {
            throw new DomainException('Cannot submit an enrollment with no courses.');
        }

        $this->status = self::STATUS_PENDING;
        $this->save();
    }

    public function approve(int $adminId): void
    {
        if ($this->status !== self::STATUS_PENDING) {
            throw new DomainException('Only pending enrollments can be approved.');
        }

        $this->status = self::STATUS_APPROVED;
        $this->approved_by_admin_id = $adminId;
        $this->save();
    }

    public function cancel(): void
    {
        if ($this->status === self::STATUS_CANCELLED) {
            throw new DomainException('This enrollment is already cancelled.');
        }

        $this->status = self::STATUS_CANCELLED;
        $this->save();
    }

    public function collegesDisplay(string $fallback = '—'): string
    {
        $colleges = $this->items
            ->map(fn (EnrollmentItem $item): string => trim((string) ($item->course?->college ?? '')))
            ->filter()
            ->unique()
            ->implode(', ');

        return $colleges !== '' ? $colleges : $fallback;
    }
}
