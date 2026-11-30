<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $user->load('admin');

            $pendingCount = Enrollment::where('status', 'pending')->count();
            $approvedCount = Enrollment::where('status', 'approved')->count();
            $activeStudentsCount = User::where('role', 'student')->where('is_active', true)->count();
            $remainingSlots = Course::whereRaw("LOWER(TRIM(course_code)) NOT LIKE 'req-%'")
                ->get()
                ->sum(fn (Course $course): int => max(0, (int) $course->max_slots - (int) $course->enrolled_count));

            $recentLogs = AuditLog::with('admin.user')
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard', compact(
                'user',
                'pendingCount',
                'approvedCount',
                'activeStudentsCount',
                'remainingSlots',
                'recentLogs'
            ));
        }

        $requirementsQuery = Course::whereRaw("LOWER(TRIM(course_code)) LIKE 'req-%'")
            ->orderBy('course_code');

        if (! $user->is_transferee) {
            $requirementsQuery->whereRaw("UPPER(TRIM(course_code)) != 'REQ-TOR'");
        }

        $requirements = $requirementsQuery->get();

        $verifiedIds = DB::table('student_courses')
            ->where('user_id', $user->id)
            ->where('status', 'passed')
            ->whereIn('course_id', $requirements->pluck('id'))
            ->pluck('course_id')
            ->all();

        $verifiedCount = count($verifiedIds);
        $totalRequirementsCount = $requirements->count();
        $unverifiedRequirements = $requirements
            ->reject(fn (Course $req): bool => in_array($req->id, $verifiedIds, true))
            ->values();

        $latestEnrollment = Enrollment::with('items.course')
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        return view('dashboard', compact(
            'user',
            'requirements',
            'verifiedCount',
            'totalRequirementsCount',
            'unverifiedRequirements',
            'latestEnrollment'
        ));
    }
}
