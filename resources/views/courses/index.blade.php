<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Program Catalog') }}
            </h2>
            @if (auth()->user()?->role === 'admin')
                <a href="{{ route('courses.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    + Add Program
                </a>
            @endif
        </div>
    </x-slot>

    <style>
        .catalog-wrapper { max-width: 1120px; margin: 24px auto; padding: 0 16px; color: #1f2937; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; cursor: pointer; border: 1px solid #2563eb; background: #2563eb; color: #fff; }
        .btn-secondary { background: #fff; color: #1f2937; border-color: #cbd5e1; }
        .btn-danger { background: #dc2626; border-color: #dc2626; color: #fff; padding: 6px 10px; font-size: 13px; border-radius: 6px; cursor: pointer; }
        .btn-sm { padding: 6px 10px; font-size: 13px; }
        .filters { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
        .filters input, .filters select { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; background: #fff; }
        .alert { padding: 10px 14px; border-radius: 6px; background: #dcfce7; color: #166534; margin-bottom: 16px; }
        .college-section { margin-bottom: 26px; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; background: #fff; }
        .college-header { background: #1e3a8a; color: #fff; padding: 10px 14px; font-size: 16px; font-weight: bold; display: flex; justify-content: space-between; align-items: center; }
        .college-count { font-size: 12px; font-weight: normal; background: rgba(255, 255, 255, 0.18); padding: 2px 8px; border-radius: 999px; }
        .catalog-wrapper table { width: 100%; border-collapse: collapse; margin: 0; }
        .catalog-wrapper th, .catalog-wrapper td { border-top: 1px solid #e5e7eb; border-right: 1px solid #e5e7eb; padding: 10px; text-align: left; vertical-align: top; }
        .catalog-wrapper th:last-child, .catalog-wrapper td:last-child { border-right: none; }
        .catalog-wrapper th { background: #f8fafc; font-size: 13px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 12px; margin: 2px 2px 2px 0; }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-full { background: #fee2e2; color: #991b1b; }
        .badge-prereq { background: #e0e7ff; color: #3730a3; border-radius: 6px; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .empty-box { padding: 16px; border: 1px solid #e5e7eb; border-radius: 8px; color: #4b5563; background: #fff; }
    </style>

    <div class="catalog-wrapper">
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form method="GET" action="{{ route('courses.index') }}" class="filters">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search program code or title..."
            >
            <select name="college" onchange="this.form.submit()">
                <option value="">All Colleges / Buildings</option>
                @foreach ($colleges as $col)
                    <option value="{{ $col }}" @selected($college === $col)>{{ $col }}</option>
                @endforeach
            </select>
            <select name="availability" onchange="this.form.submit()">
                <option value="all" @selected($availability === 'all')>All Programs</option>
                <option value="available" @selected($availability === 'available')>Available Slots</option>
                <option value="full" @selected($availability === 'full')>Full Slots</option>
            </select>
            <button type="submit" class="btn btn-sm">Filter</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        </form>

        @php
            $reqNames = [
                'REQ-SHS' => 'SHS Form 138 / Report Card',
                'REQ-PSA' => 'PSA Birth Certificate',
                'REQ-GM' => 'Good Moral Certificate',
                'REQ-EXAM' => 'Entrance Exam Passed',
                'REQ-ID' => '2x2 ID Picture',
                'REQ-MED' => 'Medical & Health Clearances: Basic physical exam, Chest X-ray, CBC, Urinalysis',
                'REQ-TOR' => 'TOR / Honorable Dismissal',
            ];

            $grouped = $courses->getCollection()->groupBy(function ($item) {
                return trim((string) $item->college) !== '' ? trim((string) $item->college) : 'Unassigned College / Building';
            });

            $orderedGroups = collect();
            $targetColleges = $college !== '' ? [$college] : $colleges;

            foreach ($targetColleges as $colName) {
                if ($grouped->has($colName)) {
                    $orderedGroups->put($colName, $grouped->get($colName)->sortBy('course_code')->values());
                }
            }

            if ($college === '') {
                foreach ($grouped as $colName => $items) {
                    if (! $orderedGroups->has($colName)) {
                        $orderedGroups->put($colName, $items->sortBy('course_code')->values());
                    }
                }
            }
        @endphp

        @forelse ($orderedGroups as $collegeName => $collegePrograms)
            <div class="college-section">
                <div class="college-header">
                    <span>{{ $collegeName }}</span>
                    <span class="college-count">{{ $collegePrograms->count() }} {{ $collegePrograms->count() === 1 ? 'Program' : 'Programs' }}</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 12%;">Program Code</th>
                            <th style="width: 26%;">Program Title</th>
                            <th style="width: 15%;">Slots (Live)</th>
                            <th style="width: 35%;">Prerequisites Needed</th>
                            @if (auth()->user()?->role === 'admin')
                                <th style="width: 12%;">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($collegePrograms as $course)
                            @php
                                $remaining = max(0, $course->max_slots - $course->enrolled_count);
                                $isOpen = $course->hasAvailableSlot();
                            @endphp
                            <tr>
                                <td><strong>{{ $course->course_code }}</strong></td>
                                <td>{{ $course->title }}</td>
                                <td>
                                    <div><strong>{{ $course->enrolled_count }} / {{ $course->max_slots }}</strong> ({{ $remaining }} left)</div>
                                    @if ($isOpen)
                                        <span class="badge badge-ok">Open</span>
                                    @else
                                        <span class="badge badge-full">Full</span>
                                    @endif
                                </td>
                                <td>
                                    @forelse ($course->prerequisites as $prereq)
                                        <span class="badge badge-prereq">
                                            <strong>{{ $prereq->course_code }}</strong> — {{ $reqNames[$prereq->course_code] ?? $prereq->title }}
                                        </span>
                                    @empty
                                        <span>None</span>
                                    @endforelse
                                </td>
                                @if (auth()->user()?->role === 'admin')
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Delete program {{ $course->course_code }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <div class="empty-box">No programs found matching your filter.</div>
        @endforelse
    </div>
</x-app-layout>
