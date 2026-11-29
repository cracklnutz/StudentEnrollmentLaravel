<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Admin Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h1 class="text-2xl font-bold mb-6">
                        Edit Admin Profile
                    </h1>

                    <p class="mb-6 text-gray-600">
                        User: {{ $user->name }}
                    </p>

                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Employee ID
                            </label>

                            <input
                                type="text"
                                name="employee_id"
                                value="{{ old('employee_id', $admin?->employee_id) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Position
                            </label>

                            <input
                                type="text"
                                name="position"
                                value="{{ old('position', $admin?->position) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                required
                            >
                        </div>

                        <div class="flex items-center gap-3">
                            <button
                                type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                            >
                                Save
                            </button>

                            <a
                                href="{{ route('admin.users.index') }}"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300"
                            >
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>