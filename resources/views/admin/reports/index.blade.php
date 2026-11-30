<x-app-layout>
    <style>
        @media print {
            nav, header, .no-print {
                display: none !important;
            }
            body, .min-h-screen {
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
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Enrollment Reports') }}
            </h2>
            <button onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                Print Summary
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Print-Only Header -->
            <div class="hidden print-only text-center border-b border-gray-300 pb-4 mb-4">
                <h1 class="text-lg font-bold uppercase">University of Southern Mindanao</h1>
                <p class="text-xs text-gray-600">Kabacan, North Cotabato</p>
                <h2 class="mt-2 text-base font-semibold">Enrollment Summary Report ({{ $semester }})</h2>
                <p class="text-xs text-gray-500">Generated: {{ $generated_at }}</p>
            </div>

            <!-- Semester Filter -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg no-print">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label for="semester" class="block text-sm font-medium text-gray-700">Filter by Semester</label>
                        <select name="semester" id="semester" class="mt-1 block w-64 rounded-md border-gray-300 shadow-sm">
                            <option value="">All Semesters</option>
                            @foreach ($available_semesters as $sem)
                                <option value="{{ $sem }}" @selected($semester === $sem)>{{ $sem }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        Apply Filter
                    </button>
                    <span class="text-xs text-gray-500 ml-auto">Generated: {{ $generated_at }}</span>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 shadow-sm sm:rounded-lg border-l-4 border-blue-600">
                    <div class="text-xs uppercase text-gray-500 font-semibold">Total Enrollments ({{ $semester }})</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900">{{ $counts['total'] }}</div>
                </div>
                <div class="bg-white p-5 shadow-sm sm:rounded-lg border-l-4 border-green-600">
                    <div class="text-xs uppercase text-gray-500 font-semibold">Approved</div>
                    <div class="mt-2 text-2xl font-bold text-green-700">{{ $counts['approved'] }}</div>
                </div>
                <div class="bg-white p-5 shadow-sm sm:rounded-lg border-l-4 border-yellow-500">
                    <div class="text-xs uppercase text-gray-500 font-semibold">Pending Review</div>
                    <div class="mt-2 text-2xl font-bold text-yellow-700">{{ $counts['pending'] }}</div>
                </div>
                <div class="bg-white p-5 shadow-sm sm:rounded-lg border-l-4 border-indigo-600">
                    <div class="text-xs uppercase text-gray-500 font-semibold">Total Approved Units</div>
                    <div class="mt-2 text-2xl font-bold text-indigo-700">{{ $total_approved_units }}</div>
                </div>
            </div>

            <!-- Course Slot Utilization -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Course Slot Utilization</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Course Code</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Title</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">College</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Units</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Enrolled / Max</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Remaining</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($courses as $course)
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2 font-medium">{{ $course->course_code }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $course->title }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $course->college ?? '—' }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $course->units }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $course->enrolled_count }} / {{ $course->max_slots }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                        {{ max(0, $course->max_slots - $course->enrolled_count) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border border-gray-300 px-4 py-4 text-center text-gray-500">No courses found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Student Enrollments & COR Links -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Enrollment Records</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Student Number</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Student Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Semester</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Units</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-center no-print">COR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($enrollments as $enrollment)
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2">{{ $enrollment->user->student_number ?? 'N/A' }}</td>
                                    <td class="border border-gray-300 px-4 py-2 font-medium">{{ $enrollment->user->name }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $enrollment->semester }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $enrollment->total_units }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center uppercase text-xs font-semibold">{{ $enrollment->status }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center no-print">
                                        <a href="{{ route('admin.reports.cor', $enrollment) }}" class="inline-block px-3 py-1 bg-indigo-600 text-white text-xs rounded hover:bg-indigo-700">
                                            View / Print COR
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border border-gray-300 px-4 py-4 text-center text-gray-500">No enrollments found for this filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
