<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Certificate of Registration (COR)') }}
            </h2>
            <div class="flex gap-2">
                @if (auth()->user()?->role === 'student')
                    <a href="{{ route('enrollments.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-300">
                        Back to My Enrollments
                    </a>
                @else
                    <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-300">
                        Back to Reports
                    </a>
                @endif
                <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-indigo-700">
                    Print COR
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg border border-gray-300">
                <!-- Header -->
                <div class="text-center border-b border-gray-300 pb-4 mb-6">
                    <p class="text-xs uppercase tracking-widest text-gray-500">Republic of the Philippines</p>
                    <h1 class="text-xl font-bold text-gray-900">UNIVERSITY OF SOUTHERN MINDANAO</h1>
                    <p class="text-sm text-gray-600">Kabacan, North Cotabato</p>
                    <h2 class="mt-3 text-base font-bold uppercase tracking-wider text-indigo-700">
                        Official Certificate of Registration
                    </h2>
                </div>

                <!-- Student Info -->
                <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                    <div>
                        <p><span class="font-semibold text-gray-700">Student Number:</span> {{ $student->student_number ?? 'N/A' }}</p>
                        <p class="mt-1"><span class="font-semibold text-gray-700">Student Name:</span> {{ $student->name }}</p>
                        <p class="mt-1"><span class="font-semibold text-gray-700">Email:</span> {{ $student->email }}</p>
                    </div>
                    <div class="text-right">
                        <p><span class="font-semibold text-gray-700">Semester:</span> {{ $enrollment->semester }}</p>
                        <p class="mt-1"><span class="font-semibold text-gray-700">Registration Status:</span> <span class="uppercase font-bold">{{ $enrollment->status }}</span></p>
                        <p class="mt-1"><span class="font-semibold text-gray-700">Date Printed:</span> {{ $generated_at }}</p>
                    </div>
                </div>

                <!-- Enrolled Subjects Table -->
                <table class="w-full border-collapse border border-gray-400 text-sm mb-6">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-400 px-3 py-2 text-left">Course Code</th>
                            <th class="border border-gray-400 px-3 py-2 text-left">Course Title</th>
                            <th class="border border-gray-400 px-3 py-2 text-left">College</th>
                            <th class="border border-gray-400 px-3 py-2 text-center">Units</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td class="border border-gray-400 px-3 py-2 font-medium">{{ $item->course->course_code }}</td>
                                <td class="border border-gray-400 px-3 py-2">{{ $item->course->title }}</td>
                                <td class="border border-gray-400 px-3 py-2">{{ $item->course->college ?? '—' }}</td>
                                <td class="border border-gray-400 px-3 py-2 text-center">{{ $item->course->units }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="border border-gray-400 px-3 py-4 text-center text-gray-500">No subjects enlisted.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50 font-bold">
                            <td colspan="3" class="border border-gray-400 px-3 py-2 text-right">Total Enrolled Units:</td>
                            <td class="border border-gray-400 px-3 py-2 text-center">{{ $total_units }}</td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Signatories -->
                <div class="grid grid-cols-2 gap-8 mt-12 pt-4 text-sm text-center">
                    <div>
                        <div class="border-t border-gray-600 pt-1 font-semibold">{{ $student->name }}</div>
                        <div class="text-xs text-gray-500">Student Signature</div>
                    </div>
                    <div>
                        <div class="border-t border-gray-600 pt-1 font-semibold">
                            {{ $approver?->user?->name ?? 'Office of the University Registrar' }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $approver?->position ?? 'Authorized Registrar Official' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
