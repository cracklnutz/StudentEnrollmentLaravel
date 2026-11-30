<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-slate-800 leading-tight">Course Enrollment ({{ $semester }})</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">{{ session('error') }}</div>
        @endif

        {{-- Current Draft Cart --}}
        <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Selected Courses</h3>
                @if ($draft->items->isNotEmpty())
                    <form method="POST" action="{{ route('enrollments.submit', $draft) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">
                            Submit Enrollment
                        </button>
                    </form>
                @endif
            </div>

            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-purple-50/70">
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-l-lg">Code</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Title</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-r-lg text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($draft->items as $item)
                        <tr class="hover:bg-violet-50/40 transition-colors">
                            <td class="py-3 px-3">
                                <span class="inline-block bg-sky-100 text-sky-800 px-2 py-0.5 rounded-lg text-xs font-semibold">{{ $item->course->course_code }}</span>
                            </td>
                            <td class="py-3 px-3 text-slate-700">{{ $item->course->title }}</td>
                            <td class="py-3 px-3 text-right">
                                <form method="POST" action="{{ route('enrollments.remove-course', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-medium hover:underline transition-colors">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-gray-500 text-sm">No courses added to your draft yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Available Courses Catalog --}}
        <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Available Courses</h3>
                <form method="GET" action="{{ route('enrollments.create') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or title..."
                        class="border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                    <button type="submit" class="px-3 py-1.5 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">Search</button>
                </form>
            </div>

            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-purple-50/70">
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-l-lg">Code</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Title</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Slots</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-r-lg text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-violet-50/40 transition-colors">
                            <td class="py-3 px-3">
                                <span class="inline-block bg-sky-100 text-sky-800 px-2 py-0.5 rounded-lg text-xs font-semibold">{{ $course->course_code }}</span>
                            </td>
                            <td class="py-3 px-3 text-slate-700">{{ $course->title }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $course->enrolled_count }} / {{ $course->max_slots }}</td>
                            <td class="py-3 px-3 text-right">
                                <form method="POST" action="{{ route('enrollments.add-course') }}">
                                    @csrf
                                    <input type="hidden" name="enrollment_id" value="{{ $draft->id }}">
                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                    <button type="submit" class="px-3 py-1 bg-sky-500 hover:bg-sky-600 text-white text-xs font-medium rounded-lg shadow-sm transition-colors">
                                        + Add
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $courses->links() }}</div>
        </div>
    </div>
</x-app-layout>
