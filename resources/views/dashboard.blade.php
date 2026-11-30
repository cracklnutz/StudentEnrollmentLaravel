<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-slate-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if ($user->role === 'admin')
                {{-- ===== ADMIN PORTAL ===== --}}

                {{-- Admin Welcome Hero Banner --}}
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-6">
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-purple-100 text-purple-800">
                                    Administrator
                                </span>
                                <span class="text-xs text-gray-400">•</span>
                                <span class="text-xs text-gray-500">{{ $user->admin?->position ?? 'Admin Staff' }}</span>
                            </div>
                            <h1 class="text-2xl font-bold text-slate-900">Welcome back, {{ $user->name }}</h1>
                            <p class="text-sm text-gray-500 mt-1">
                                Employee ID: <span class="font-medium text-slate-700">{{ $user->admin?->employee_id ?? 'N/A' }}</span>
                            </p>
                        </div>
                        {{-- Academic illustration --}}
                        <div class="flex-shrink-0 hidden sm:flex items-center justify-center w-28 h-24 rounded-2xl bg-gradient-to-br from-purple-50 to-sky-50">
                            <svg viewBox="0 0 80 70" class="w-20 h-16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <ellipse cx="40" cy="58" rx="28" ry="4" fill="#e0e7ff" opacity="0.5"/>
                                <path d="M40 10 L70 24 L40 38 L10 24 Z" fill="#6366f1" opacity="0.9"/>
                                <path d="M18 28 L18 46 Q40 52 62 46 L62 28 L40 38 Z" fill="#818cf8" opacity="0.7"/>
                                <circle cx="62" cy="24" r="3" fill="#38bdf8"/>
                                <line x1="62" y1="24" x2="62" y2="52" stroke="#38bdf8" stroke-width="2"/>
                                <ellipse cx="62" cy="53" rx="3" ry="2" fill="#38bdf8"/>
                                {{-- Checklist --}}
                                <rect x="26" y="20" width="16" height="18" rx="2" fill="white" opacity="0.8"/>
                                <line x1="29" y1="25" x2="39" y2="25" stroke="#6366f1" stroke-width="1.5"/>
                                <line x1="29" y1="29" x2="39" y2="29" stroke="#6366f1" stroke-width="1.5"/>
                                <line x1="29" y1="33" x2="35" y2="33" stroke="#38bdf8" stroke-width="1.5"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- 4-Column KPI Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100">
                                <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pending Approvals</span>
                        </div>
                        <div class="text-3xl font-bold text-slate-900">{{ $pendingCount }}</div>
                    </div>

                    <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-100">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Approved</span>
                        </div>
                        <div class="text-3xl font-bold text-slate-900">{{ $approvedCount }}</div>
                    </div>

                    <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-sky-100">
                                <svg class="w-5 h-5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Active Students</span>
                        </div>
                        <div class="text-3xl font-bold text-slate-900">{{ $activeStudentsCount }}</div>
                    </div>

                    <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100">
                                <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </span>
                            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Remaining Program Slots</span>
                        </div>
                        <div class="text-3xl font-bold text-slate-900">{{ $remainingSlots }}</div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6">
                    <h3 class="text-sm font-semibold text-slate-700 mb-4 uppercase tracking-wider">Quick Actions</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.enrollments.index') }}" class="px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">
                            Approvals Queue
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 text-sm font-medium rounded-xl transition-colors">
                            User Management
                        </a>
                        <a href="{{ route('courses.index') }}" class="px-4 py-2 bg-sky-50 hover:bg-sky-100 text-sky-800 border border-sky-200 text-sm font-medium rounded-xl transition-colors">
                            Program Catalog
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 text-sm font-medium rounded-xl transition-colors">
                            Reports
                        </a>
                    </div>
                </div>

                {{-- Recent System Activity --}}
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6 overflow-x-auto">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Recent System Activity</h3>
                        <a href="{{ route('admin.audit-logs.index') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-800 transition-colors">
                            View All Logs →
                        </a>
                    </div>

                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-purple-50/70">
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-l-lg">Date &amp; Time</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Admin</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Action</th>
                                <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-r-lg">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-purple-100">
                            @forelse ($recentLogs as $log)
                                <tr class="hover:bg-violet-50/40 transition-colors">
                                    <td class="py-3 px-3 text-gray-500 whitespace-nowrap">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-800">{{ $log->admin?->user?->name ?? 'Admin #' . $log->admin_id }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 bg-purple-100 text-purple-800 rounded-lg text-xs font-semibold">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-gray-700">{{ $log->details }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500">No recent activity recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            @else
                {{-- ===== STUDENT PORTAL ===== --}}

                {{-- Student Welcome Hero Banner --}}
                <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-6">
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-sky-100 text-sky-800">
                                    Student
                                </span>
                                @if ($user->is_transferee)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-purple-100 text-purple-800">
                                        Transferee
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-indigo-100 text-indigo-800">
                                        New Student / Freshman
                                    </span>
                                @endif
                            </div>
                            <h1 class="text-2xl font-bold text-slate-900">Welcome back, {{ $user->name }}</h1>
                            <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-500">
                                <span>Student Number:</span>
                                @if ($user->student_number)
                                    <span class="font-semibold text-slate-700">{{ $user->student_number }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-lg text-xs font-semibold bg-amber-100 text-amber-800">
                                        Pending Enrollment Approval
                                    </span>
                                @endif
                            </div>
                        </div>
                        {{-- Academic illustration --}}
                        <div class="flex-shrink-0 hidden sm:flex items-center justify-center w-28 h-24 rounded-2xl bg-gradient-to-br from-sky-50 to-purple-50">
                            <svg viewBox="0 0 80 70" class="w-20 h-16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <ellipse cx="40" cy="58" rx="28" ry="4" fill="#e0f2fe" opacity="0.5"/>
                                <path d="M40 10 L70 24 L40 38 L10 24 Z" fill="#0ea5e9" opacity="0.9"/>
                                <path d="M18 28 L18 46 Q40 52 62 46 L62 28 L40 38 Z" fill="#38bdf8" opacity="0.7"/>
                                <circle cx="62" cy="24" r="3" fill="#818cf8"/>
                                <line x1="62" y1="24" x2="62" y2="52" stroke="#818cf8" stroke-width="2"/>
                                <ellipse cx="62" cy="53" rx="3" ry="2" fill="#818cf8"/>
                                {{-- Checklist --}}
                                <rect x="26" y="20" width="16" height="18" rx="2" fill="white" opacity="0.9"/>
                                <polyline points="29,27 31,30 36,24" stroke="#0ea5e9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                                <line x1="29" y1="32" x2="39" y2="32" stroke="#c7d2fe" stroke-width="1.5"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Two-Column Status Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Left Card: Admission Requirements --}}
                    <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Admission Requirements</h3>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-purple-100 text-purple-800">
                                    {{ $verifiedCount }} / {{ $totalRequirementsCount }} Verified
                                </span>
                            </div>

                            @if ($unverifiedRequirements->isEmpty())
                                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        All Requirements Verified
                                    </span>
                                    <p class="text-xs text-emerald-700 mt-2">
                                        All required admission documents have been verified by the Registrar.
                                    </p>
                                </div>
                            @else
                                <p class="text-xs text-gray-500 mb-3">
                                    The following documents are still pending verification:
                                </p>
                                <ul class="space-y-2">
                                    @foreach ($unverifiedRequirements as $req)
                                        <li class="p-2.5 bg-amber-50 border border-amber-200 rounded-xl text-xs text-gray-800">
                                            <span class="font-semibold text-amber-900">{{ $req->course_code }}</span>
                                            <span class="text-gray-700"> — {{ $req->title }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>

                    {{-- Right Card: Current Enrollment --}}
                    <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Current Enrollment</h3>
                                @if ($latestEnrollment)
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold uppercase
                                        {{ $latestEnrollment->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                        {{ $latestEnrollment->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                        {{ $latestEnrollment->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : '' }}
                                        {{ $latestEnrollment->status === 'draft' ? 'bg-slate-100 text-slate-700' : '' }}">
                                        {{ $latestEnrollment->status }}
                                    </span>
                                @endif
                            </div>

                            @if ($latestEnrollment)
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <span class="text-gray-500">Semester:</span>
                                        <span class="font-medium text-slate-900 ml-1">{{ $latestEnrollment->semester }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500 block mb-1">Enlisted Programs:</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @forelse ($latestEnrollment->items as $item)
                                                <span class="inline-block bg-sky-100 text-sky-800 px-2.5 py-0.5 rounded-lg text-xs font-medium">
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
                                <a href="{{ route('enrollments.cor', $latestEnrollment) }}" class="inline-block px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                                    View / Print COR
                                </a>
                            @elseif ($latestEnrollment && in_array($latestEnrollment->status, ['draft', 'pending'], true))
                                <a href="{{ route('enrollments.create') }}" class="inline-block px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                                    View Enlistment
                                </a>
                            @else
                                <a href="{{ route('enrollments.create') }}" class="inline-block px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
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
