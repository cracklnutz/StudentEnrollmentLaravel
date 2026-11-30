<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-lg text-slate-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">

            @if (session('success') || session('status'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm">
                    {{ session('success') ?? session('status') }}
                </div>
            @endif

            {{-- Search --}}
            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-5">
                <form method="GET" action="{{ route('admin.users.index') }}">
                    <div class="flex gap-3">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search by name, email, or student number"
                            class="flex-1 border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm"
                        >
                        <button
                            type="submit"
                            class="px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors"
                        >
                            Search
                        </button>
                    </div>
                </form>
            </div>

            {{-- Users Table --}}
            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-purple-50/70">
                                <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider">Name</th>
                                <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider">Email</th>
                                <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider">ID Number</th>
                                <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider">Role</th>
                                <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider">College / Staff Role</th>
                                <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider">Status</th>
                                <th class="py-2.5 px-4 text-xs font-semibold text-purple-900 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-purple-100">
                            @foreach ($users as $user)
                                <tr class="hover:bg-violet-50/40 transition-colors">
                                    <td class="py-3 px-4 font-medium text-slate-800">
                                        {{ $user->name }}
                                    </td>

                                    <td class="py-3 px-4 text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    {{-- 3rd Column: ID Number --}}
                                    <td class="py-3 px-4">
                                        @if ($user->role === 'admin')
                                            <div class="font-medium text-slate-800">{{ $user->admin?->employee_id ?? 'N/A' }}</div>
                                            @if ($user->admin?->position)
                                                <div class="text-xs text-gray-500">{{ $user->admin->position }}</div>
                                            @endif
                                        @else
                                            @if ($user->student_number)
                                                <span class="font-medium text-slate-800">{{ $user->student_number }}</span>
                                            @else
                                                <span class="inline-block px-2 py-0.5 rounded-lg bg-amber-100 text-amber-800 text-xs font-medium">Pending Approval</span>
                                            @endif
                                        @endif
                                    </td>

                                    {{-- 4th Column: Role --}}
                                    <td class="py-3 px-4">
                                        @if ($user->role === 'admin')
                                            <span class="inline-block px-2 py-0.5 rounded-lg bg-purple-100 text-purple-800 text-xs font-semibold capitalize">{{ $user->role }}</span>
                                        @else
                                            <span class="inline-block px-2 py-0.5 rounded-lg bg-sky-100 text-sky-800 text-xs font-semibold capitalize">{{ $user->role }}</span>
                                        @endif
                                    </td>

                                    {{-- 5th Column: College / Staff Role --}}
                                    <td class="py-3 px-4 text-sm">
                                        @if ($user->role === 'admin')
                                            <span class="font-medium text-slate-700">{{ $user->admin?->position ?? 'Admin Staff' }}</span>
                                        @else
                                            @php
                                                $enrolledCollege = $user->enrolledCollegeLabel();
                                            @endphp
                                            @if ($enrolledCollege === 'Not Enrolled')
                                                <span class="italic text-gray-400 text-xs">Not Enrolled</span>
                                            @else
                                                {{ $enrolledCollege }}
                                            @endif
                                        @endif
                                    </td>

                                    <td class="py-3 px-4">
                                        @if ($user->is_active)
                                            <span class="inline-block px-2 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-semibold">Active</span>
                                        @else
                                            <span class="inline-block px-2 py-0.5 rounded-lg bg-rose-100 text-rose-800 text-xs font-semibold">Inactive</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap gap-2">
                                            @if ($user->is_active)
                                                <form method="POST" action="{{ route('admin.users.deactivate', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-medium rounded-lg transition-colors">
                                                        Deactivate
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.activate', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-medium rounded-lg transition-colors">
                                                        Activate
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($user->role === 'admin' ? 'Edit' : 'Make Admin')
                                                <a
                                                href="{{ route('admin.users.edit', $user) }}"
                                                class="px-3 py-1 bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-medium rounded-lg transition-colors"
                                                >
                                                    {{ $user->role === 'admin' ? 'Edit' : 'Make Admin' }}
                                                </a>
                                            @endif

                                            @if ($user->role === 'student')
                                                <a
                                                    href="{{ route('admin.users.requirements', $user) }}"
                                                    class="px-3 py-1 bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 text-xs font-medium rounded-lg transition-colors"
                                                >
                                                    Requirements
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-5">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
