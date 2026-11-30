<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-lg text-slate-800 leading-tight">Enrollment Approval Queue</h2>
            <form method="GET" action="{{ route('admin.enrollments.index') }}" class="flex gap-2">
                <select name="status" class="border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </form>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-purple-50/70">
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-l-lg">Student</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Semester</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Subjects</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Status</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-r-lg text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($enrollments as $enrollment)
                        <tr class="hover:bg-violet-50/40 transition-colors">
                            <td class="py-3 px-3 font-medium text-slate-800">{{ $enrollment->user->name ?? 'Unknown' }}</td>
                            <td class="py-3 px-3 text-gray-600">{{ $enrollment->semester }}</td>
                            <td class="py-3 px-3">
                                @foreach ($enrollment->items as $item)
                                    <span class="inline-block bg-sky-100 text-sky-800 px-2 py-0.5 rounded-lg text-xs font-medium mr-1 mb-0.5">
                                        {{ $item->course->course_code ?? 'N/A' }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold uppercase
                                    {{ $enrollment->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $enrollment->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $enrollment->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : '' }}
                                    {{ $enrollment->status === 'draft' ? 'bg-slate-100 text-slate-700' : '' }}">
                                    {{ $enrollment->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($enrollment->status === 'pending')
                                        <form method="POST" action="{{ route('admin.enrollments.approve', $enrollment) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-medium rounded-lg shadow-sm transition-colors">
                                                Approve
                                            </button>
                                        </form>
                                    @endif
                                    @if ($enrollment->status !== 'cancelled')
                                        <form method="POST" action="{{ route('admin.enrollments.cancel', $enrollment) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-rose-500 hover:bg-rose-600 text-white text-xs font-medium rounded-lg shadow-sm transition-colors">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">No submitted enrollments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $enrollments->links() }}</div>
        </div>
    </div>
</x-app-layout>
