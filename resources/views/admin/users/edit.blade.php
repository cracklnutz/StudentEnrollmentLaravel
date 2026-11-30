<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-indigo-700 transition-colors">User Management</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <h2 class="font-semibold text-lg text-slate-800 leading-tight">
                {{ __('Edit Admin Profile') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-7">

                <h1 class="text-xl font-bold text-indigo-950 mb-1">Edit Admin Profile</h1>
                <p class="mb-6 text-sm text-gray-500">User: <span class="font-medium text-slate-700">{{ $user->name }}</span></p>

                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block font-medium text-sm text-indigo-900 mb-1">
                            Employee ID
                        </label>

                        <input
                            type="text"
                            name="employee_id"
                            value="{{ old('employee_id', $admin?->employee_id) }}"
                            class="block w-full border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm"
                            required
                        >
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-indigo-900 mb-1">
                            Position
                        </label>

                        <input
                            type="text"
                            name="position"
                            value="{{ old('position', $admin?->position) }}"
                            class="block w-full border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm"
                            required
                        >
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button
                            type="submit"
                            class="px-5 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors"
                        >
                            Save
                        </button>

                        <a
                            href="{{ route('admin.users.index') }}"
                            class="px-5 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 text-sm font-medium rounded-xl transition-colors"
                        >
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>