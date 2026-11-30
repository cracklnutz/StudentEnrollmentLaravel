<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-lg text-slate-800 leading-tight">
                {{ __('Program Catalog') }}
            </h2>
            @if (auth()->user()?->role === 'admin')
                <a href="{{ route('courses.create') }}" class="inline-flex items-center px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">
                    + Add Program
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">

            @if (session('status'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm">{{ session('status') }}</div>
            @endif

            {{-- Filters --}}
            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                <form method="GET" action="{{ route('courses.index') }}" class="flex flex-wrap gap-3 items-center">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search program code or title..."
                        class="flex-1 min-w-48 border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm"
                    >
                    <select name="college" onchange="this.form.submit()" class="border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                        <option value="">All Colleges / Buildings</option>
                        @foreach ($colleges as $col)
                            <option value="{{ $col }}" @selected($college === $col)>{{ $col }}</option>
                        @endforeach
                    </select>
                    <select name="availability" onchange="this.form.submit()" class="border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                        <option value="all" @selected($availability === 'all')>All Programs</option>
                        <option value="available" @selected($availability === 'available')>Available Slots</option>
                        <option value="full" @selected($availability === 'full')>Full Slots</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">Filter</button>
                    <a href="{{ route('courses.index') }}" class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 text-sm font-medium rounded-xl transition-colors">Reset</a>
                </form>
            </div>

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
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm overflow-hidden">
                    {{-- College header --}}
                    <div class="flex items-center justify-between px-5 py-3.5 bg-indigo-950">
                        <span class="text-sm font-semibold text-white">{{ $collegeName }}</span>
                        <span class="text-xs font-medium bg-white/15 text-white px-2.5 py-0.5 rounded-full">
                            {{ $collegePrograms->count() }} {{ $collegePrograms->count() === 1 ? 'Program' : 'Programs' }}
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-purple-50/70">
                                    <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider w-[12%]">Program Code</th>
                                    <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider w-[26%]">Program Title</th>
                                    <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider w-[15%]">Slots (Live)</th>
                                    <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider w-[35%]">Prerequisites Needed</th>
                                    @if (auth()->user()?->role === 'admin')
                                        <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider w-[12%]">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-purple-100">
                                @foreach ($collegePrograms as $course)
                                    @php
                                        $remaining = max(0, $course->max_slots - $course->enrolled_count);
                                        $isOpen = $course->hasAvailableSlot();
                                    @endphp
                                    <tr class="hover:bg-violet-50/40 transition-colors">
                                        <td class="py-3 px-4 font-semibold text-sky-800">
                                            <span class="inline-block bg-sky-100 text-sky-800 px-2 py-0.5 rounded-lg text-xs font-semibold">{{ $course->course_code }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-slate-700">{{ $course->title }}</td>
                                        <td class="py-3 px-4">
                                            <div class="font-medium text-slate-800">{{ $course->enrolled_count }} / {{ $course->max_slots }} <span class="text-gray-400 font-normal">({{ $remaining }} left)</span></div>
                                            @if ($isOpen)
                                                <span class="inline-block mt-1 px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">Open</span>
                                            @else
                                                <span class="inline-block mt-1 px-2 py-0.5 bg-rose-100 text-rose-700 rounded-lg text-xs font-semibold">Full</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            @forelse ($course->prerequisites as $prereq)
                                                <span class="inline-block mb-1 mr-1 px-2 py-0.5 bg-purple-100 text-purple-800 rounded-lg text-xs font-medium">
                                                    <strong>{{ $prereq->course_code }}</strong> — {{ $reqNames[$prereq->course_code] ?? $prereq->title }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-gray-400">None</span>
                                            @endforelse
                                        </td>
                                        @if (auth()->user()?->role === 'admin')
                                            <td class="py-3 px-4">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('courses.edit', $course) }}" class="px-3 py-1 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 text-xs font-medium rounded-lg transition-colors">Edit</a>
                                                    <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Delete program {{ $course->course_code }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-medium rounded-lg transition-colors">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-10 text-center text-gray-500">
                    No programs found matching your filter.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
