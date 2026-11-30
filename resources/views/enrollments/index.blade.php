<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Enrollments</h2>
            <a href="{{ route('enrollments.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + Enroll Courses
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
        @endif

        {{-- "Enroll in Easy Steps" Guidance Card --}}
        <div class="bg-white shadow-sm rounded-lg p-6 border border-indigo-100">
            <p class="text-gray-500 text-sm mb-5 italic">
                Your academic journey starts here — enroll in three easy steps.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="flex flex-col gap-2 p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-7 h-7 bg-indigo-600 text-white text-xs font-bold rounded-full">1</span>
                        <h3 class="font-semibold text-gray-800 text-sm">Choose Programs</h3>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Browse open programs and verify your prerequisites are met before enlisting.
                    </p>
                </div>

                <div class="flex flex-col gap-2 p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-7 h-7 bg-indigo-600 text-white text-xs font-bold rounded-full">2</span>
                        <h3 class="font-semibold text-gray-800 text-sm">Submit for Approval</h3>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Send your enlistment draft to the Registrar for review and official approval.
                    </p>
                </div>

                <div class="flex flex-col gap-2 p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-7 h-7 bg-indigo-600 text-white text-xs font-bold rounded-full">3</span>
                        <h3 class="font-semibold text-gray-800 text-sm">Print Your COR</h3>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Download or print your official Certificate of Registration once approved.
                    </p>
                </div>
            </div>

            <a href="{{ route('enrollments.create') }}" class="inline-block px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                Enroll Now →
            </a>
        </div>

        {{-- Enrollment History --}}
        <div class="bg-white shadow-sm rounded-lg p-6 overflow-x-auto">
            <h3 class="text-base font-semibold text-gray-800 mb-4">Your Enrollment Records</h3>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-sm text-gray-600">
                        <th class="py-2">Semester</th>
                        <th class="py-2">Courses</th>
                        <th class="py-2">College</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Submitted</th>
                        <th class="py-2">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td class="py-3 font-medium">{{ $enrollment->semester }}</td>
                            <td class="py-3">
                                @foreach ($enrollment->items as $item)
                                    <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-xs mr-1">
                                        {{ $item->course->course_code ?? 'N/A' }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-3">{{ $enrollment->collegesDisplay('—') }}</td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold uppercase
                                    {{ $enrollment->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $enrollment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $enrollment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $enrollment->status === 'draft' ? 'bg-gray-100 text-gray-800' : '' }}">
                                    {{ $enrollment->status }}
                                </span>
                            </td>
                            <td class="py-3 text-gray-500">{{ $enrollment->created_at->format('M d, Y') }}</td>
                            <td class="py-3">
                                @if ($enrollment->status === 'approved')
                                    <a href="{{ route('enrollments.cor', $enrollment) }}" class="inline-block px-3 py-1 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-700">
                                        View / Print COR
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center">
                                <p class="text-gray-500 mb-3">No enrollments yet.</p>
                                <a href="{{ route('enrollments.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-700">
                                    Enroll Now →
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $enrollments->links() }}</div>
        </div>

    </div>
</x-app-layout>
