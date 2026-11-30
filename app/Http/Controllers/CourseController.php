<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public const COLLEGES = [
        'College of Agriculture',
        'College of Business Development Economics Management',
        'College of Arts and Social Science',
        'College of Engineering and Computer Technology',
        'College of Nursing',
        'College of Education',
        'College of Science and Mathematics',
        'College of Veterinary Medicine',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $availability = (string) $request->string('availability', 'all');
        $college = trim((string) $request->string('college', ''));

        $query = Course::query()
            ->with('prerequisites')
            ->where('course_code', 'not like', 'REQ-%')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('course_code', 'like', "\%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('college', 'like', "%{$search}%");
                });
            })
            ->when($college !== '', function ($q) use ($college) {
                $cleanCollege = trim($college);
                $q->whereRaw('LOWER(TRIM(college)) = ?', [mb_strtolower($cleanCollege)]);
            })
            ->when($availability === 'available', function ($q) {
                $q->whereColumn('enrolled_count', '<', 'max_slots');
            })
            ->when($availability === 'full', function ($q) {
                $q->whereColumn('enrolled_count', '>=', 'max_slots');
            })
            ->orderBy('college')
            ->orderBy('course_code')
            ->orderBy('title');

        $courses = $query->paginate(50)->withQueryString();

        return view('courses.index', [
            'courses' => $courses,
            'search' => $search,
            'availability' => $availability,
            'college' => $college,
            'colleges' => self::COLLEGES,
        ]);
    }

    public function create(): View
    {
        $allCourses = Course::query()
            ->where('course_code', 'not like', 'REQ-%')
            ->orderBy('course_code')
            ->get();

        return view('courses.create', [
            'allCourses' => $allCourses,
            'colleges' => self::COLLEGES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_code' => ['required', 'string', 'max:30', 'unique:courses,course_code'],
            'title' => ['required', 'string', 'max:150'],
            'college' => ['required', 'string', Rule::in(self::COLLEGES)],
            'units' => ['nullable', 'integer', 'min:0', 'max:12'],
            'max_slots' => ['required', 'integer', 'min:1', 'max:500'],
            'prerequisite_ids' => ['nullable', 'array'],
            'prerequisite_ids.*' => ['string', 'max:50'],
        ]);

        $course = Course::create([
            'course_code' => strtoupper(trim($validated['course_code'])),
            'title' => trim($validated['title']),
            'college' => trim($validated['college']),
            'units' => (int) ($validated['units'] ?? 0), 'max_slots' => (int) $validated['max_slots'],
            'enrolled_count' => 0,
        ]);

        $prerequisiteIds = $this->resolvePrerequisiteIds(
            $validated['prerequisite_ids'] ?? [], $course->id
        );

        $course->prerequisites()->sync($prerequisiteIds);

        return redirect()
            ->route('courses.index')
            ->with('status', "Program {$course->course_code} created.");
    }

    public function edit(Course $course): View
    {
        $course->load('prerequisites');
        $otherCourses = Course::query()
            ->where('id', '!=', $course->id)
            ->where('course_code', 'not like', 'REQ-%')
            ->orderBy('course_code')
            ->get();

        return view('courses.edit', [
            'course' => $course,
            'otherCourses' => $otherCourses,
            'colleges' => self::COLLEGES,
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'course_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('courses', 'course_code')->ignore($course->id),
            ],
            'title' => ['required', 'string', 'max:150'],
            'college' => ['required', 'string', Rule::in(self::COLLEGES)],
            'units' => ['nullable', 'integer', 'min:0', 'max:12'],
            'max_slots' => ['required', 'integer', 'min:0', 'max:500'],
            'prerequisite_ids' => ['nullable', 'array'],
            'prerequisite_ids.*' => ['string', 'max:50'],
        ]);

        $newMaxSlots = (int) $validated['max_slots'];
        if ($newMaxSlots < $course->enrolled_count) {
            return back()
                ->withInput()
                ->withErrors([
                    'max_slots' => "Max slots ({$newMaxSlots}) cannot be lower than current enrolled count ({$course->enrolled_count}).",
                ]);
        }

        $course->update([
            'course_code' => strtoupper(trim($validated['course_code'])),
            'title' => trim($validated['title']),
            'college' => trim($validated['college']),
            'units' => (int) ($validated['units'] ?? 0),
            'max_slots' => $newMaxSlots,
        ]);

        $prerequisiteIds = $this->resolvePrerequisiteIds(
            $validated['prerequisite_ids'] ?? [], $course->id
        );

        $course->prerequisites()->sync($prerequisiteIds);

        return redirect()
            ->route('courses.index')
            ->with('status', "Program {$course->course_code} updated.");
    }

    public function destroy(Course $course): RedirectResponse
    {
        $code = $course->course_code;
        $course->prerequisites()->detach();
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('status', "Program {$code} deleted.");
    }

    private function resolvePrerequisiteIds(array $items, int $excludeId): array
    {
        $labels = [
            'REQ-SHS' => 'Senior High School Form 138 / Report Card',
            'REQ-PSA' => 'PSA Birth Certificate',
            'REQ-GM' => 'Certificate of Good Moral Character',
            'REQ-EXAM' => 'Entrance Exam Passed',
            'REQ-ID' => '2x2 ID Picture',
            'REQ-MED' => 'Medical & Health Clearances: Basic physical exam, Chest X-ray, CBC, Urinalysis',
            'REQ-TOR' => 'Transcript of Records / Honorable Dismissal (Transferee)',
        ];

        $ids = [];

        foreach ($items as $item) {
            $raw = trim((string) $item);
            if ($raw === '') {
                continue;
            }

            if (ctype_digit($raw)) {
                $id = (int) $raw;
                if ($id !== $excludeId && Course::whereKey($id)->exists()) {
                    $ids[] = $id;
                }

                continue;
            }

            $code = strtoupper($raw);
            $prereq = Course::firstOrCreate(
                ['course_code' => $code],
                [
                    'title' => $labels[$code] ?? $code,
                    'units' => 1,
                    'max_slots' => 500,
                    'enrolled_count' => 0,
                ]
            );

            if ($prereq->id !== $excludeId) {
                $ids[] = $prereq->id;
            }
        }

        return array_values(array_unique($ids));
    }
}
