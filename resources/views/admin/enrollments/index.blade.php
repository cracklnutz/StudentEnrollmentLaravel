<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Enrollment Approval Queue</h2>
            <form method="GET" action="{{ route('admin.enrollments.index') }}" class="flex gap-2">
                <select name="status" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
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
            <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-6 overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2">Student</th>
                        <th class="py-2">Semester</th>
                        <th class="py-2">Subjects</th>
                        <th class="py-2">Units</th>
                        <th class="py-2">Status</th>
                        <th class="py-2 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td class="py-3 font-medium">{{ $enrollment->user->name ?? 'Unknown' }}</td>
                            <td class="py-3">{{ $enrollment->semester }}</td>
                            <td class="py-3">
                                @foreach ($enrollment->items as $item)
                                    <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-xs mr-1">
                                        {{ $item->course->course_code ?? 'N/A' }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-3">{{ $enrollment->total_units }}</td>
                            <td class="py-3 uppercase font-semibold text-xs">{{ $enrollment->status }}</td>
                            <td class="py-3 text-right space-x-2">
                                @if ($enrollment->status === 'pending')
                                    <form method="POST" action="{{ route('admin.enrollments.approve', $enrollment) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                                            Approve
                                        </button>
                                    </form>
                                @endif
                                @if ($enrollment->status !== 'cancelled')
                                    <form method="POST" action="{{ route('admin.enrollments.cancel', $enrollment) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                            Cancel
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-500">No submitted enrollments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $enrollments->links() }}</div>
        </div>
    </div>
</x-app-layout>
