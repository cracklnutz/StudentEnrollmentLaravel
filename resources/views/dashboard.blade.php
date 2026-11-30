<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($user->role === 'admin')
                {{-- Admin Welcome Banner --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-600">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ $user->name }}</h1>
                            <p class="text-sm text-gray-600 mt-1">
                                Employee ID: <span class="font-medium text-gray-800">{{ $user->admin?->employee_id ?? 'N/A' }}</span>
                                <span class="mx-2 text-gray-300">|</span>
                                Position: <span class="font-medium text-gray-800">{{ $user->admin?->position ?? 'Administrator' }}</span>
                            </p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800 self-start sm:self-center">
                            Admin Portal
                        </span>
                    </div>
                </div>

                {{-- 4-Column Summary Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 shadow-sm sm:rounded-lg border-l-4 border-yellow-500">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Pending Approvals</div>
                        <div class="mt-2 text-3xl font-bold text-yellow-700">{{ $pendingCount }}</div>
                    </div>

                    <div class="bg-white p-5 shadow-sm sm:rounded-lg border-l-4 border-green-600">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Approved Enrollments</div>
                        <div class="mt-2 text-3xl font-bold text-green-700">{{ $approvedCount }}</div>
                    </div>

                    <div class="bg-white p-5 shadow-sm sm:rounded-lg border-l-4 border-blue-600">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Active Students</div>
                        <div class="mt-2 text-3xl font-bold text-blue-700">{{ $activeStudentsCount }}</div>
                    </div>

                    <div class="bg-white p-5 shadow-sm sm:rounded-lg border-l-4 border-indigo-600">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Remaining Program Slots</div>
                        <div class="mt-2 text-3xl font-bold text-indigo-700">{{ $remainingSlots }}</div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-4">Quick Actions</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.enrollments.index') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                            Approvals Queue
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                            User Management
                        </a>
                        <a href="{{ route('courses.index') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            Program Catalog
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                            Reports
                        </a>
                    </div>
                </div>

                {{-- Recent System Activity --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-semibold text-gray-800">Recent System Activity</h3>
                        <a href="{{ route('admin.audit-logs.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                            View All Logs →
                        </a>
                    </div>

                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b text-gray-600">
                                <th class="py-2 pr-4">Date &amp; Time</th>
                                <th class="py-2 pr-4">Admin</th>
                                <th class="py-2 pr-4">Action</th>
                                <th class="py-2">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($recentLogs as $log)
                                <tr>
                                    <td class="py-3 pr-4 text-gray-500 whitespace-nowrap">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                                    <td class="py-3 pr-4 font-medium">{{ $log->admin?->user?->name ?? 'Admin #' . $log->admin_id }}</td>
                                    <td class="py-3 pr-4">
                                        <span class="px-2 py-0.5 bg-indigo-100 text-indigo-800 rounded text-xs font-semibold">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-gray-700">{{ $log->details }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-500">No recent activity recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                {{-- Student Welcome Banner --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-600">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ $user->name }}</h1>
                            <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-gray-600">
                                <span>Student Number:</span>
                                @if ($user->student_number)
                                    <span class="font-semibold text-gray-900">{{ $user->student_number }}</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                        Pending Enrollment Approval
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div>
                            @if ($user->is_transferee)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                    Transferee
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                    New Student / Freshman
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Two-Column Status Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Left Card: Admission Requirements --}}
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-semibold text-gray-800">Admission Requirements</h3>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">
                                    {{ $verifiedCount }} / {{ $totalRequirementsCount }} Verified
                                </span>
                            </div>

                            @if ($unverifiedRequirements->isEmpty())
                                <div class="p-4 bg-green-50 border border-green-200 rounded-md">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        All Requirements Verified
                                    </span>
                                    <p class="text-xs text-green-700 mt-2">
                                        All required admission documents have been verified by the Registrar.
                                    </p>
                                </div>
                            @else
                                <p class="text-xs text-gray-600 mb-3">
                                    The following documents are still pending verification:
                                </p>
                                <ul class="space-y-2">
                                    @foreach ($unverifiedRequirements as $req)
                                        <li class="p-2.5 bg-yellow-50 border border-yellow-200 rounded-md text-xs text-gray-800">
                                            <span class="font-semibold text-yellow-900">{{ $req->course_code }}</span>
                                            <span class="text-gray-700"> — {{ $req->title }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>

                    {{-- Right Card: Current Enrollment --}}
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-semibold text-gray-800">Current Enrollment</h3>
                                @if ($latestEnrollment)
                                    <span class="px-2.5 py-1 rounded text-xs font-semibold uppercase
                                        {{ $latestEnrollment->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $latestEnrollment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $latestEnrollment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $latestEnrollment->status === 'draft' ? 'bg-gray-100 text-gray-800' : '' }}">
                                        {{ $latestEnrollment->status }}
                                    </span>
                                @endif
                            </div>

                            @if ($latestEnrollment)
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <span class="text-gray-500">Semester:</span>
                                        <span class="font-medium text-gray-900">{{ $latestEnrollment->semester }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500 block mb-1">Enlisted Programs:</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @forelse ($latestEnrollment->items as $item)
                                                <span class="inline-block bg-indigo-50 text-indigo-800 px-2.5 py-0.5 rounded text-xs font-medium">
                                                    {{ $item->course->course_code ?? 'N/A' }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-gray-400">No programs added yet.</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-sm text-gray-500">
                                    You do not have any enrollment records yet. Start by choosing your degree program.
                                </p>
                            @endif
                        </div>

                        <div class="mt-6">
                            @if ($latestEnrollment && $latestEnrollment->status === 'approved')
                                <a href="{{ route('enrollments.cor', $latestEnrollment) }}" class="inline-block px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                                    View / Print COR
                                </a>
                            @elseif ($latestEnrollment && in_array($latestEnrollment->status, ['draft', 'pending'], true))
                                <a href="{{ route('enrollments.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                                    View Enlistment
                                </a>
                            @else
                                <a href="{{ route('enrollments.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                                    Enroll Now →
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
