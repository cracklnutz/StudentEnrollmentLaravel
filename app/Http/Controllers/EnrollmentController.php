<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentItem;
use App\Reports\StudentCORReport;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    private function ensureStudent(): void
    {
        abort_if(Auth::user()?->role !== 'student', 403, 'Only students can manage course enrollments.');
    }

    public function index(): View
    {

        $this->ensureStudent();
        $enrollments = Enrollment::with('items.course')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('enrollments.index', compact('enrollments'));
    }

    public function create(Request $request): View
    {
        $this->ensureStudent();
        $semester = $request->input('semester', '1st Semester 2026-2027');

        $draft = Enrollment::with('items.course')
            ->firstOrCreate(
                [
                    'user_id' => Auth::id(),
                    'semester' => $semester,
                    'status' => Enrollment::STATUS_DRAFT,
                ],
                ['total_units' => 0]
            );

        $courses = Course::query()
            ->where('course_code', 'not like', 'REQ-%')
            ->when($request->search, function ($query, $search) {
                $query->where('course_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('enrollments.create', compact('draft', 'courses', 'semester'));
    }

    public function addCourse(Request $request, EnrollmentService $service): RedirectResponse
    {
        $this->ensureStudent();
        $validated = $request->validate([
            'enrollment_id' => ['required', 'exists:enrollments,id'],
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $enrollment = Enrollment::where('id', $validated['enrollment_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $course = Course::findOrFail($validated['course_id']);

        try {
            $service->addCourse($enrollment, $course);

            return back()->with('success', "{$course->course_code} added to your enrollment.");
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function removeCourse(EnrollmentItem $item): RedirectResponse
    {
        $this->ensureStudent();
        $enrollment = $item->enrollment;

        if ($enrollment->user_id !== Auth::id() || $enrollment->status !== Enrollment::STATUS_DRAFT) {
            abort(403);
        }

        $enrollment->total_units = max(0, (int) $enrollment->total_units - (int) $item->course->units);
        $enrollment->save();
        $item->delete();

        return back()->with('success', 'Course removed from draft.');
    }

    public function submit(Enrollment $enrollment): RedirectResponse
    {
        $this->ensureStudent();
        if ($enrollment->user_id !== Auth::id()) {
            abort(403);
        }

        try {
            $enrollment->submit();

            return redirect()->route('enrollments.index')
                ->with('success', 'Enrollment submitted for admin approval.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cor(Enrollment $enrollment): View
    {
        $this->ensureStudent();

        if ($enrollment->user_id !== Auth::id()) {
            abort(403, 'You can only view your own Certificate of Registration.');
        }

        if ($enrollment->status !== 'approved') {
            abort(403, 'Certificate of Registration is only available for approved enrollments.');
        }

        $data = (new StudentCORReport)->generate([
            'enrollment_id' => $enrollment->id,
        ]);

        return view('admin.reports.cor', $data);
    }
}
