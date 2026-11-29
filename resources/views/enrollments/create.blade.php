<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Course Enrollment ({{ $semester }})</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
        @endif

        {{-- Current Draft Cart --}}
        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-lg">Selected Courses (Total Units: {{ $draft->total_units }})</h3>
                @if ($draft->items->isNotEmpty())
                    <form method="POST" action="{{ route('enrollments.submit', $draft) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                            Submit Enrollment
                        </button>
                    </form>
                @endif
            </div>

            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2">Code</th>
                        <th class="py-2">Title</th>
                        <th class="py-2">Units</th>
                        <th class="py-2 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($draft->items as $item)
                        <tr>
                            <td class="py-2 font-medium">{{ $item->course->course_code }}</td>
                            <td class="py-2">{{ $item->course->title }}</td>
                            <td class="py-2">{{ $item->course->units }}</td>
                            <td class="py-2 text-right">
                                <form method="POST" action="{{ route('enrollments.remove-course', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">No courses added to your draft yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Available Courses Catalog --}}
        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-lg">Available Courses</h3>
                <form method="GET" action="{{ route('enrollments.create') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or title..."
                        class="border-gray-300 rounded-md text-sm">
                    <button type="submit" class="px-3 py-1.5 bg-gray-800 text-white text-sm rounded-md">Search</button>
                </form>
            </div>

            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2">Code</th>
                        <th class="py-2">Title</th>
                        <th class="py-2">Units</th>
                        <th class="py-2">Slots</th>
                        <th class="py-2 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($courses as $course)
                        <tr>
                            <td class="py-2 font-medium">{{ $course->course_code }}</td>
                            <td class="py-2">{{ $course->title }}</td>
                            <td class="py-2">{{ $course->units }}</td>
                            <td class="py-2">{{ $course->enrolled_count }} / {{ $course->max_slots }}</td>
                            <td class="py-2 text-right">
                                <form method="POST" action="{{ route('enrollments.add-course') }}">
                                    @csrf
                                    <input type="hidden" name="enrollment_id" value="{{ $draft->id }}">
                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                    <button type="submit" class="px-3 py-1 bg-indigo-600 text-white text-xs rounded hover:bg-indigo-700">
                                        + Add
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $courses->links() }}</div>
        </div>
    </div>
</x-app-layout>
