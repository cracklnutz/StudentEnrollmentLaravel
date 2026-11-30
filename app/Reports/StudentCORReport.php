<?php

namespace App\Reports;

use App\Contracts\ReportInterface;
use App\Models\Admin;
use App\Models\Enrollment;

class StudentCORReport implements ReportInterface
{
    public function generate(array $filters = []): array
    {
        $enrollmentId = $filters['enrollment_id'] ?? null;

        $enrollment = Enrollment::with(['user', 'items.course'])
            ->findOrFail($enrollmentId);

        $approver = $enrollment->approved_by_admin_id
            ? Admin::with('user')->find($enrollment->approved_by_admin_id)
            : null;

        return [
            'enrollment' => $enrollment,
            'student' => $enrollment->user,
            'items' => $enrollment->items,
            'total_units' => $enrollment->total_units,
            'approver' => $approver,
            'generated_at' => now()->format('F d, Y h:i A'),
        ];
    }
}
