<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-lg text-slate-800 leading-tight">My Enrollments</h2>
            <a href="{{ route('enrollments.create') }}" class="px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">
                + Enroll Courses
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm">{{ session('success') }}</div>
        @endif

        {{-- Enrollment Steps Card --}}
        <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6">
            <p class="text-gray-500 text-sm mb-5 italic">
                Your academic journey starts here — enroll in three easy steps.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="flex flex-col gap-2 p-4 bg-sky-50 rounded-xl border border-sky-100">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-7 h-7 bg-sky-500 text-white text-xs font-bold rounded-full">1</span>
                        <h3 class="font-semibold text-slate-800 text-sm">Choose Programs</h3>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Browse open programs and verify your prerequisites are met before enlisting.
                    </p>
                </div>

                <div class="flex flex-col gap-2 p-4 bg-purple-50 rounded-xl border border-purple-100">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-7 h-7 bg-purple-500 text-white text-xs font-bold rounded-full">2</span>
                        <h3 class="font-semibold text-slate-800 text-sm">Submit for Approval</h3>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Send your enlistment draft to the Registrar for review and official approval.
                    </p>
                </div>

                <div class="flex flex-col gap-2 p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-7 h-7 bg-indigo-700 text-white text-xs font-bold rounded-full">3</span>
                        <h3 class="font-semibold text-slate-800 text-sm">Print Your COR</h3>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Download or print your official Certificate of Registration once approved.
                    </p>
                </div>
            </div>

            <a href="{{ route('enrollments.create') }}" class="inline-block px-5 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                Enroll Now →
            </a>
        </div>

        {{-- Enrollment History Table --}}
        <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6 overflow-x-auto">
            <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-5">Your Enrollment Records</h3>

            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-purple-50/70">
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-l-lg">Semester</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Courses</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">College</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Status</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Submitted</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-r-lg">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($enrollments as $enrollment)
                        <tr class="hover:bg-violet-50/40 transition-colors">
                            <td class="py-3 px-3 font-medium text-slate-800">{{ $enrollment->semester }}</td>
                            <td class="py-3 px-3">
                                @foreach ($enrollment->items as $item)
                                    <span class="inline-block bg-sky-100 text-sky-800 px-2 py-0.5 rounded-lg text-xs font-medium mr-1 mb-0.5">
                                        {{ $item->course->course_code ?? 'N/A' }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-3 px-3 text-gray-600">{{ $enrollment->collegesDisplay('—') }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold uppercase
                                    {{ $enrollment->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $enrollment->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $enrollment->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : '' }}
                                    {{ $enrollment->status === 'draft' ? 'bg-slate-100 text-slate-700' : '' }}">
                                    {{ $enrollment->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-gray-500">{{ $enrollment->created_at->format('M d, Y') }}</td>
                            <td class="py-3 px-3">
                                @if ($enrollment->status === 'approved')
                                    <a href="{{ route('enrollments.cor', $enrollment) }}" class="inline-block px-3 py-1 bg-sky-500 hover:bg-sky-600 text-white text-xs font-semibold rounded-lg transition-colors">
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
                                <a href="{{ route('enrollments.create') }}" class="inline-block px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-xs font-semibold rounded-xl transition-colors">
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
