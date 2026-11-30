<x-app-layout>
    <style>
        @media print {
            nav, header, aside, .no-print {
                display: none !important;
            }
            body, .min-h-screen, main {
                background: #ffffff !important;
            }
            .py-12 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }
            .print-only {
                display: block !important;
            }
        }
    </style>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-lg text-slate-800 leading-tight">
                {{ __('Enrollment Reports') }}
            </h2>
            <button onclick="window.print()" class="no-print px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">
                Print Summary
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Print-Only Header --}}
            <div class="hidden print-only text-center border-b border-gray-300 pb-4 mb-4">
                <h1 class="text-lg font-bold uppercase">University of Southern Mindanao</h1>
                <p class="text-xs text-gray-600">Kabacan, North Cotabato</p>
                <h2 class="mt-2 text-base font-semibold">Enrollment Summary Report ({{ $semester }})</h2>
                <p class="text-xs text-gray-500">Generated: {{ $generated_at }}</p>
            </div>

            {{-- Semester Filter --}}
            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6 no-print">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label for="semester" class="block text-sm font-medium text-indigo-900 mb-1">Filter by Semester</label>
                        <select name="semester" id="semester" class="block w-64 rounded-xl border-purple-200 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                            <option value="">All Semesters</option>
                            @foreach ($available_semesters as $sem)
                                <option value="{{ $sem }}" @selected($semester === $sem)>{{ $sem }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">
                        Apply Filter
                    </button>
                    <span class="text-xs text-gray-500 ml-auto">Generated: {{ $generated_at }}</span>
                </form>
            </div>

            {{-- Summary KPI Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-sky-100">
                            <svg class="w-5 h-5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </span>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Enrollments ({{ $semester ?: 'All' }})</span>
                    </div>
                    <div class="text-3xl font-bold text-slate-900">{{ $counts['total'] }}</div>
                </div>
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-100">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Approved</span>
                    </div>
                    <div class="text-3xl font-bold text-emerald-700">{{ $counts['approved'] }}</div>
                </div>
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100">
                            <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pending Review</span>
                    </div>
                    <div class="text-3xl font-bold text-amber-700">{{ $counts['pending'] }}</div>
                </div>
            </div>

            {{-- Course Slot Utilization --}}
            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-5">Course Slot Utilization</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-purple-50/70">
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-l-lg">Course Code</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Title</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">College</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider text-center">Enrolled / Max</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider text-center rounded-r-lg">Remaining</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-purple-100">
                            @forelse ($courses as $course)
                                <tr class="hover:bg-violet-50/40 transition-colors">
                                    <td class="py-3 px-3">
                                        <span class="inline-block bg-sky-100 text-sky-800 px-2 py-0.5 rounded-lg text-xs font-semibold">{{ $course->course_code }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-700">{{ $course->title }}</td>
                                    <td class="py-3 px-3 text-gray-600">{{ $course->college ?? '—' }}</td>
                                    <td class="py-3 px-3 text-center font-medium text-slate-800">{{ $course->enrolled_count }} / {{ $course->max_slots }}</td>
                                    <td class="py-3 px-3 text-center font-semibold text-slate-900">
                                        {{ max(0, $course->max_slots - $course->enrolled_count) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-500">No courses found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Student Enrollments & COR Links --}}
            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-5">Student Enrollment Records</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-purple-50/70">
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-l-lg">Student Number</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Student Name</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">College</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Semester</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider text-center">Status</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider text-center rounded-r-lg no-print">COR</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-purple-100">
                            @forelse ($enrollments as $enrollment)
                                <tr class="hover:bg-violet-50/40 transition-colors">
                                    <td class="py-3 px-3 text-gray-600">{{ $enrollment->user->student_number ?? 'N/A' }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-800">{{ $enrollment->user->name }}</td>
                                    <td class="py-3 px-3 text-gray-600">{{ $enrollment->collegesDisplay('—') }}</td>
                                    <td class="py-3 px-3 text-gray-600">{{ $enrollment->semester }}</td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold uppercase
                                            {{ $enrollment->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                            {{ $enrollment->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                            {{ $enrollment->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : '' }}
                                            {{ $enrollment->status === 'draft' ? 'bg-slate-100 text-slate-700' : '' }}">
                                            {{ $enrollment->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-center no-print">
                                        @if($enrollment->status === 'approved')
<a href="{{ route('admin.reports.cor', $enrollment) }}" class="inline-block px-3 py-1 bg-sky-500 hover:bg-sky-600 text-white text-xs font-medium rounded-lg shadow-sm transition-colors">
                                            View / Print COR
                                        </a>
@else
<span class="text-xs text-slate-400">—</span>
@endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-500">No enrollments found for this filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
