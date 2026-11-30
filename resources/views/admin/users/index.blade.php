<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h1 class="text-2xl font-bold mb-6">
                        User Management
                    </h1>

                    @if (session('success') || session('status'))
                        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                            {{ session('success') ?? session('status') }}
                        </div>
                    @endif

                    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6">
                        <div class="flex gap-2">
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search by name, email, or student number"
                                class="border-gray-300 rounded-md shadow-sm w-full"
                            >

                            <button
                                type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                            >
                                Search
                            </button>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-left">Name</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Email</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">ID Number</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Role</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">College / Staff Role</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $user->name }}
                                        </td>

                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $user->email }}
                                        </td>

                                        {{-- 3rd Column: ID Number --}}
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if ($user->role === 'admin')
                                                <div class="font-medium text-gray-900">{{ $user->admin?->employee_id ?? 'N/A' }}</div>
                                                @if ($user->admin?->position)
                                                    <div class="text-xs text-gray-500">{{ $user->admin->position }}</div>
                                                @endif
                                            @else
                                                @if ($user->student_number)
                                                    {{ $user->student_number }}
                                                @else
                                                    <span class="italic text-yellow-700 text-xs">Pending Approval</span>
                                                @endif
                                            @endif
                                        </td>

                                        {{-- 4th Column: Role --}}
                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $user->role }}
                                        </td>

                                        {{-- 5th Column: College / Staff Role --}}
                                        <td class="border border-gray-300 px-4 py-2 text-sm">
                                            @if ($user->role === 'admin')
                                                <span class="font-medium text-gray-800">{{ $user->admin?->position ?? 'Admin Staff' }}</span>
                                            @else
                                                @php
                                                    $enrolledCollege = $user->enrolledCollegeLabel();
                                                @endphp
                                                @if ($enrolledCollege === 'Not Enrolled')
                                                    <span class="italic text-gray-500 text-xs">Not Enrolled</span>
                                                @else
                                                    {{ $enrolledCollege }}
                                                @endif
                                            @endif
                                        </td>

                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if ($user->is_active)
                                                <form method="POST" action="{{ route('admin.users.deactivate', $user) }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700"
                                                    >
                                                        Deactivate
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.activate', $user) }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="px-3 py-1 bg-green-600 text-white rounded-md hover:bg-green-700"
                                                    >
                                                        Activate
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($user->role === 'admin' ? 'Edit' : 'Make Admin')
                                                <a
                                                href="{{ route('admin.users.edit', $user) }}"
                                                class="mt-2 inline-block px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                                                >
                                                    {{ $user->role === 'admin' ? 'Edit' : 'Make Admin' }}
                                                </a>
                                            @endif

                                            @if ($user->role === 'student')
                                                <a
                                                    href="{{ route('admin.users.requirements', $user) }}"
                                                    class="mt-2 inline-block px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                                                >
                                                    Requirements
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>
