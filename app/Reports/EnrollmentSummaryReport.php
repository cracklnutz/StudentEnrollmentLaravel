<?php

namespace App\Reports;

use App\Contracts\ReportInterface;
use App\Models\Course;
use App\Models\Enrollment;

class EnrollmentSummaryReport implements ReportInterface
{
    public function generate(array $filters = []): array
    {
        $semester = trim((string) ($filters['semester'] ?? ''));

        $query = Enrollment::with(['user', 'items.course'])->latest();

        if ($semester !== '') {
            $query->where('semester', $semester);
        }

        $enrollments = $query->get();

        $availableSemesters = Enrollment::query()
            ->select('semester')
            ->distinct()
            ->orderByDesc('semester')
            ->pluck('semester');

        $courses = Course::where('course_code', 'not like', 'REQ-%')
            ->orderBy('course_code')
            ->get();

        return [
            'semester' => $semester !== '' ? $semester : 'All Semesters',
            'available_semesters' => $availableSemesters,
            'counts' => [
                'total' => $enrollments->count(),
                'approved' => $enrollments->where('status', 'approved')->count(),
                'pending' => $enrollments->where('status', 'pending')->count(),
                'draft' => $enrollments->where('status', 'draft')->count(),
                'cancelled' => $enrollments->where('status', 'cancelled')->count(),
            ],
            'total_approved_units' => $enrollments
                ->where('status', 'approved')
                ->sum('total_units'),
            'courses' => $courses,
            'enrollments' => $enrollments,
            'generated_at' => now()->format('F d, Y h:i A'),
        ];
    }
}
