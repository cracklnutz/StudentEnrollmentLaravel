<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Enrollments</h2>
            <a href="{{ route('enrollments.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + Enroll Courses
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-6 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-sm text-gray-600">
                        <th class="py-2">Semester</th>
                        <th class="py-2">Courses</th>
                        <th class="py-2">Total Units</th>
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
                            <td class="py-3">{{ $enrollment->total_units }}</td>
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
                            <td colspan="6" class="py-6 text-center text-gray-500">No enrollments yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $enrollments->links() }}</div>
        </div>
    </div>
</x-app-layout>
